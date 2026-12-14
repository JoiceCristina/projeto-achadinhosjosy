<?php

namespace App\Models;

use CodeIgniter\Model;

class FavoritoModel extends Model
{
    protected $table = 'favoritos';
    protected $primaryKey = 'id';
    protected $returnType = 'object';

    protected $allowedFields = [
        'usuario_id',
        'produto_id'
    ];

    protected $useTimestamps = false;
}
