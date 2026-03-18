<?php

namespace App\Controllers;

use App\Models\TipoUsuarioModel;
use App\Models\UsuarioModel;
use App\Services\PasswordService;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class Usuarios extends BaseController
{
    private TipoUsuarioModel $tipoModel;
    private UsuarioModel $usuarioModel;
    private PasswordService $passwordService;

    public function __construct()
    {
        $this->tipoModel    = model(TipoUsuarioModel::class);
        $this->usuarioModel = model(UsuarioModel::class);
        $this->passwordService = new PasswordService();
    }

    public function index(): string
    {
        $data['tipos'] = $this->tipoModel->findAll();
        return $this->renderView('usuarios/formulario', $data);
    }

    public function store(): RedirectResponse|ResponseInterface
    {
        $rules = [
            'tipo_usuario_id'     => 'required|integer',
            'nombre'              => 'required|max_length[128]',
            'apellidos'           => 'required|max_length[128]',
            'sexo'                => 'required|in_list[M,F,Otro]',
            'correo'              => 'required|valid_email|max_length[255]|is_unique[usuarios.correo]',
            'telefono'            => 'required|max_length[20]',
            'codigo_postal'       => 'required|max_length[10]',
            'colonia'             => 'required|max_length[128]',
            'delegacion_municipio' => 'required|max_length[128]',
            'estado'              => 'required|max_length[64]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $password = $this->passwordService->generar();
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $this->usuarioModel->insert([
            'tipo_usuario_id'      => (int) $this->request->getPost('tipo_usuario_id'),
            'nombre'               => $this->request->getPost('nombre'),
            'apellidos'            => $this->request->getPost('apellidos'),
            'sexo'                 => $this->request->getPost('sexo'),
            'correo'               => $this->request->getPost('correo'),
            'telefono'             => $this->request->getPost('telefono'),
            'codigo_postal'        => $this->request->getPost('codigo_postal'),
            'colonia'              => $this->request->getPost('colonia'),
            'delegacion_municipio' => $this->request->getPost('delegacion_municipio'),
            'estado'               => $this->request->getPost('estado'),
            'password_hash'        => $hash,
            'estatus'              => 'activo',
            'fecha_registro'        => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to('usuarios/reportes')->with('success', 'Usuario registrado. Contraseña generada: ' . $password);
    }

    public function reportes(): string
    {
        $data['usuarios'] = $this->usuarioModel->getAllWithTipo();
        return $this->renderView('usuarios/reportes', $data);
    }

    /**
     * Devuelve el listado de usuarios en JSON para actualización en tiempo real (AJAX).
     * Incluye token CSRF actual para que los formularios dinámicos sigan siendo válidos.
     */
    public function reportesJson(): ResponseInterface
    {
        $usuarios = $this->usuarioModel->getAllWithTipo();
        return $this->response->setJSON([
            'usuarios'    => $usuarios,
            'actualizado' => date('Y-m-d H:i:s'),
            'csrf_name'   => csrf_token(),
            'csrf_hash'   => csrf_hash(),
        ]);
    }

    public function show(int $id): string|RedirectResponse
    {
        $usuario = $this->usuarioModel->getWithTipo($id);
        if ($usuario === null) {
            return redirect()->to('usuarios/reportes')->with('error', 'Usuario no encontrado.');
        }
        $data['usuario'] = $usuario;
        return $this->renderView('usuarios/detalle', $data);
    }

    public function edit(int $id): string|RedirectResponse
    {
        $usuario = $this->usuarioModel->find($id);
        if ($usuario === null) {
            return redirect()->to('usuarios/reportes')->with('error', 'Usuario no encontrado.');
        }
        $data['usuario'] = $usuario;
        $data['tipos']   = $this->tipoModel->findAll();
        return $this->renderView('usuarios/editar', $data);
    }

    public function update(int $id): RedirectResponse
    {
        $usuario = $this->usuarioModel->find($id);
        if ($usuario === null) {
            return redirect()->to('usuarios/reportes')->with('error', 'Usuario no encontrado.');
        }

        $rules = [
            'tipo_usuario_id'     => 'required|integer',
            'nombre'              => 'required|max_length[128]',
            'apellidos'           => 'required|max_length[128]',
            'sexo'                => 'required|in_list[M,F,Otro]',
            'correo'              => "required|valid_email|max_length[255]|is_unique[usuarios.correo,id,{$id}]",
            'telefono'            => 'required|max_length[20]',
            'codigo_postal'       => 'required|max_length[10]',
            'colonia'             => 'required|max_length[128]',
            'delegacion_municipio' => 'required|max_length[128]',
            'estado'              => 'required|max_length[64]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->usuarioModel->update($id, [
            'tipo_usuario_id'      => (int) $this->request->getPost('tipo_usuario_id'),
            'nombre'               => $this->request->getPost('nombre'),
            'apellidos'            => $this->request->getPost('apellidos'),
            'sexo'                 => $this->request->getPost('sexo'),
            'correo'               => $this->request->getPost('correo'),
            'telefono'             => $this->request->getPost('telefono'),
            'codigo_postal'        => $this->request->getPost('codigo_postal'),
            'colonia'              => $this->request->getPost('colonia'),
            'delegacion_municipio' => $this->request->getPost('delegacion_municipio'),
            'estado'               => $this->request->getPost('estado'),
        ]);

        return redirect()->to('usuarios/reportes')->with('success', 'Usuario actualizado.');
    }

    public function delete(int $id): RedirectResponse
    {
        $usuario = $this->usuarioModel->find($id);
        if ($usuario === null) {
            return redirect()->to('usuarios/reportes')->with('error', 'Usuario no encontrado.');
        }
        $this->usuarioModel->update($id, ['estatus' => 'inactivo']);
        return redirect()->to('usuarios/reportes')->with('success', 'Usuario desactivado.');
    }

    public function exportarExcel(): ResponseInterface
    {
        $usuarios = $this->usuarioModel->getAllWithTipo();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Usuarios');

        $headers = ['ID', 'Nombre', 'Apellidos', 'Correo', 'Tipo', 'Estatus', 'Fecha registro'];
        $col = 'A';
        foreach ($headers as $h) {
            $sheet->setCellValue($col . '1', $h);
            $col++;
        }
        $row = 2;
        foreach ($usuarios as $u) {
            $sheet->setCellValue('A' . $row, $u['id'] ?? '');
            $sheet->setCellValue('B' . $row, $u['nombre'] ?? '');
            $sheet->setCellValue('C' . $row, $u['apellidos'] ?? '');
            $sheet->setCellValue('D' . $row, $u['correo'] ?? '');
            $sheet->setCellValue('E' . $row, $u['tipo_nombre'] ?? '');
            $sheet->setCellValue('F' . $row, $u['estatus'] ?? '');
            $sheet->setCellValue('G' . $row, $u['fecha_registro'] ?? '');
            $row++;
        }

        $filename = 'reporte_usuarios_' . date('Y-m-d_His') . '.xlsx';
        $writer = new Xlsx($spreadsheet);
        $tempFile = WRITEPATH . $filename;
        $writer->save($tempFile);
        $body = file_get_contents($tempFile);
        @unlink($tempFile);

        return $this->response
            ->setHeader('Content-Type', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody($body);
    }
}
