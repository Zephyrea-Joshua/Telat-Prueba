<?php

namespace App\Models;

use CodeIgniter\Model;

class TipoUsuarioModel extends Model
{
    protected $table            = 'tipos_usuario';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $allowedFields    = ['nombre'];
    protected $useTimestamps    = false;

    protected $validationRules = [
        'nombre' => 'required|max_length[64]',
    ];
}
