<?php

namespace App\Models;

use CodeIgniter\Model;

class UsuarioModel extends Model
{
    protected $table            = 'usuarios';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $allowedFields    = [
        'tipo_usuario_id', 'nombre', 'apellidos', 'sexo', 'correo', 'telefono',
        'codigo_postal', 'colonia', 'delegacion_municipio', 'estado',
        'password_hash', 'estatus', 'fecha_registro',
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    protected $validationRules = [
        'tipo_usuario_id'      => 'required|integer',
        'nombre'               => 'required|max_length[128]',
        'apellidos'            => 'required|max_length[128]',
        'sexo'                 => 'required|in_list[M,F,Otro]',
        'correo'               => 'required|valid_email|max_length[255]',
        'telefono'             => 'required|max_length[20]',
        'codigo_postal'        => 'required|max_length[10]',
        'colonia'              => 'required|max_length[128]',
        'delegacion_municipio'  => 'required|max_length[128]',
        'estado'               => 'required|max_length[64]',
    ];

    protected $validationMessages = [
        'correo' => [
            'is_unique' => 'El correo ya está registrado.',
        ],
    ];

    public function getWithTipo(int $id): ?array
    {
        $builder = $this->db->table($this->table . ' u')
            ->select('u.*, t.nombre as tipo_nombre')
            ->join('tipos_usuario t', 't.id = u.tipo_usuario_id')
            ->where('u.id', $id);
        $row = $builder->get()->getRowArray();
        return $row ?: null;
    }

    public function getAllWithTipo(?int $perPage = null): array
    {
        $builder = $this->db->table($this->table . ' u')
            ->select('u.id, u.nombre, u.apellidos, u.correo, u.estatus, u.fecha_registro, t.nombre as tipo_nombre')
            ->join('tipos_usuario t', 't.id = u.tipo_usuario_id')
            ->orderBy('u.id', 'DESC');
        if ($perPage !== null) {
            return $builder->get($perPage)->getResultArray();
        }
        return $builder->get()->getResultArray();
    }
}
