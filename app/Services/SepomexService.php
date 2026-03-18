<?php

namespace App\Services;

use CodeIgniter\HTTP\CURLRequest;

/**
 * Consulta datos de dirección por código postal
 * API: https://sepomex.nitrostudio.com.mx/api/20240120/cp/{CODIGO_POSTAL}.json
 */
class SepomexService
{
    private const BASE_URL = 'https://sepomex.nitrostudio.com.mx/api/20240120/cp/';

    public function __construct(
        private CURLRequest $client
    ) {
    }

    /**
     * Colonias: lista de {value: nombre colonia, label: nombre + tipo para diferenciar}.
     *
     * @return array{colonias: list<array{value: string, label: string}>, delegacion: string|null, estado: string|null}|null
     */
    public function buscarPorCp(string $cp): ?array
    {
        $cp = preg_replace('/\D/', '', $cp);
        if (strlen($cp) !== 5) {
            return null;
        }

        $url = self::BASE_URL . $cp . '.json';
        $body = $this->fetchUrl($url);
        if ($body === null || $body === '') {
            return null;
        }

        $decoded = json_decode($body, true);
        if (!is_array($decoded)) {
            return null;
        }

        $postcodes = $decoded['data']['postcodes'] ?? null;
        if (!is_array($postcodes) || empty($postcodes)) {
            return null;
        }

        $colonias = [];
        $delegacion = null;
        $estado = null;

        foreach ($postcodes as $row) {
            $asenta = trim((string) ($row['d_asenta'] ?? ''));
            $tipo   = trim((string) ($row['d_tipo_asenta'] ?? ''));
            if ($asenta !== '') {
                $colonias[] = [
                    'value' => $asenta,
                    'label' => $tipo !== '' ? $asenta . ' (' . $tipo . ')' : $asenta,
                ];
            }
            if ($delegacion === null) {
                $delegacion = trim((string) ($row['d_mnpio'] ?? '')) ?: null;
            }
            if ($estado === null) {
                $estado = trim((string) ($row['d_estado'] ?? '')) ?: null;
            }
        }

        return [
            'colonias'   => $colonias,
            'delegacion' => $delegacion,
            'estado'     => $estado,
        ];
    }

    /**
     * Obtiene el cuerpo de la URL: intenta CURL y luego file_get_contents si falla (p. ej. SSL en Windows).
     */
    private function fetchUrl(string $url): ?string
    {
        try {
            $this->client->setHeader('User-Agent', 'Mozilla/5.0 (compatible; PruebaTecnica/1.0)');
            $this->client->setHeader('Accept', 'application/json');
            $response = $this->client->get($url, ['timeout' => 10]);
            if ($response->getStatusCode() === 200) {
                $body = $response->getBody();
                if ($body !== null && $body !== '') {
                    return $body;
                }
            }
        } catch (\Throwable $e) {
            // CURL puede fallar por SSL en Windows; intentar fallback
        }

        if (ini_get('allow_url_fopen')) {
            $ctx = stream_context_create([
                'http' => [
                    'timeout'       => 10,
                    'ignore_errors' => true,
                    'header'       => "User-Agent: Mozilla/5.0 (compatible; PruebaTecnica/1.0)\r\nAccept: application/json\r\n",
                ],
                'ssl' => [
                    'verify_peer'      => false,
                    'verify_peer_name' => false,
                ],
            ]);
            $body = @file_get_contents($url, false, $ctx);
            if ($body !== false && $body !== '') {
                return $body;
            }
        }

        return null;
    }
}
