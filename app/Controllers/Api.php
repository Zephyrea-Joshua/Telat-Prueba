<?php

namespace App\Controllers;

use App\Services\SepomexService;
use CodeIgniter\HTTP\ResponseInterface;

class Api extends BaseController
{
    public function codigoPostal(string $cp): ResponseInterface
    {
        try {
            $sepomex = new SepomexService(\Config\Services::curlrequest());
            $result  = $sepomex->buscarPorCp($cp);
            return $this->response->setJSON($result ?? ['error' => 'No se encontraron datos']);
        } catch (\Throwable $e) {
            return $this->response->setStatusCode(200)
                ->setJSON(['error' => 'Error al consultar el código postal.']);
        }
    }
}
