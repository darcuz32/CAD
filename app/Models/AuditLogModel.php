<?php

declare(strict_types=1);

namespace App\Models;

use CodeIgniter\Model;

/**
 * Audit log storage (table: audit_logs).
 *
 * Audit records are append-only: there is no updated_at / deleted_at column.
 * Write through App\Services\AuditService rather than using this model directly.
 */
class AuditLogModel extends Model
{
    protected $table            = 'audit_logs';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'user_id',
        'action',
        'entity',
        'entity_id',
        'old_values',
        'new_values',
        'ip_address',
        'user_agent',
        'region_code',
    ];

    // JSON columns are encoded on write and decoded to arrays on read.
    protected array $casts = [
        'id'         => 'int',
        'user_id'    => '?int',
        'old_values' => '?json-array',
        'new_values' => '?json-array',
    ];

    // Only created_at exists on this table.
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = '';
    protected $deletedField  = '';

    protected $validationRules = [
        'action'    => 'required|max_length[20]',
        'entity'    => 'required|max_length[100]',
        'entity_id' => 'permit_empty|max_length[100]',
    ];

    /**
     * Restrict to a specific entity (and optionally a single record).
     */
    public function forEntity(string $entity, int|string|null $entityId = null): static
    {
        $this->where('entity', $entity);

        if ($entityId !== null) {
            $this->where('entity_id', (string) $entityId);
        }

        return $this;
    }

    /**
     * Restrict to records performed by a given user.
     */
    public function forUser(int $userId): static
    {
        $this->where('user_id', $userId);

        return $this;
    }

    /**
     * Restrict to a given action (e.g. "update").
     */
    public function forAction(string $action): static
    {
        $this->where('action', $action);

        return $this;
    }

    /**
     * Restrict to a created_at date range (inclusive). Dates as 'Y-m-d' or 'Y-m-d H:i:s'.
     */
    public function between(?string $from = null, ?string $to = null): static
    {
        if ($from !== null) {
            $this->where('created_at >=', strlen($from) === 10 ? $from . ' 00:00:00' : $from);
        }

        if ($to !== null) {
            $this->where('created_at <=', strlen($to) === 10 ? $to . ' 23:59:59' : $to);
        }

        return $this;
    }

    /**
     * Newest first.
     */
    public function latestFirst(): static
    {
        $this->orderBy('created_at', 'DESC')->orderBy('id', 'DESC');

        return $this;
    }
}
