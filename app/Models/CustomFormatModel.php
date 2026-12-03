<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

/**
 * Formatos personalizados en PDF (tabla custom_formats). Solo se listan y generan por ahora.
 */
class CustomFormatModel extends Model
{
    protected $table          = 'custom_formats';
    protected $primaryKey     = 'id';
    protected $returnType     = 'array';
    protected $useSoftDeletes = true;
    protected $allowedFields  = ['code', 'name', 'description'];
    protected $useTimestamps  = true;
    protected $dateFormat     = 'datetime';
    protected $createdField   = 'created_at';
    protected $updatedField   = 'updated_at';
}
