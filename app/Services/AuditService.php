<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\AuditLogModel;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use DateTimeInterface;
use JsonSerializable;
use Stringable;
use Throwable;

/**
 * Central audit trail writer/reader backed by the `audit_logs` table.
 *
 * Usage (anywhere: controllers, models, services, commands):
 *
 *     service('audit')->created('users', $id, $data);
 *     service('audit')->updated('users', $id, $before, $after);
 *     service('audit')->deleted('users', $id, $before);
 *     service('audit')->log('export', 'reports', null, null, ['format' => 'csv']);
 *
 *     // or with the global helper defined in app/Common.php
 *     audit()->login($userId);
 *
 * Auditing never breaks the calling operation: failures are written to the
 * application log and the write method returns null.
 */
class AuditService
{
    public const ACTION_CREATE  = 'create';
    public const ACTION_UPDATE  = 'update';
    public const ACTION_DELETE  = 'delete';
    public const ACTION_RESTORE = 'restore';
    public const ACTION_VIEW    = 'view';
    public const ACTION_LOGIN   = 'login';
    public const ACTION_LOGOUT  = 'logout';
    public const ACTION_FAILED  = 'login_failed';

    private const MASK = '********';

    /**
     * Keys whose values are never stored in plain text (case-insensitive, matched anywhere in nested arrays).
     *
     * @var list<string>
     */
    protected array $sensitiveKeys = [
        'password',
        'password_hash',
        'password_confirm',
        'pass_confirm',
        'secret',
        'secret2',
        'token',
        'access_token',
        'refresh_token',
        'api_key',
        'remember_token',
        'csrf_test_name',
    ];

    /**
     * Keys ignored when computing an update diff (they change on every save).
     *
     * @var list<string>
     */
    protected array $ignoredDiffKeys = [
        'updated_at',
    ];

    public function __construct(
        protected AuditLogModel $model,
        protected ?RequestInterface $request = null,
    ) {
    }

    // ---------------------------------------------------------------------
    // Writing
    // ---------------------------------------------------------------------

    /**
     * Generic audit entry. Returns the inserted audit_logs.id, or null on failure.
     *
     * @param array<string, mixed>|object|null $oldValues
     * @param array<string, mixed>|object|null $newValues
     * @param int|null                         $userId    Overrides the logged-in user (e.g. for CLI jobs or login events)
     */
    public function log(
        string $action,
        string $entity,
        int|string|null $entityId = null,
        array|object|null $oldValues = null,
        array|object|null $newValues = null,
        ?int $userId = null,
    ): ?int {
        try {
            $old = $this->normalize($oldValues);
            $new = $this->normalize($newValues);

            $id = $this->model->insert([
                'user_id'    => $userId ?? $this->currentUserId(),
                'action'     => mb_substr($action, 0, 20),
                'entity'     => mb_substr($entity, 0, 100),
                'entity_id'  => $entityId === null ? null : mb_substr((string) $entityId, 0, 100),
                'old_values' => $old === [] ? null : $old,
                'new_values' => $new === [] ? null : $new,
                'ip_address' => $this->ipAddress(),
                'user_agent' => $this->userAgent(),
                'region_code' => config('Region')->code,
            ], true);

            if ($id === false) {
                log_message('error', 'AuditService: failed to write audit log: {errors}', [
                    'errors' => json_encode($this->model->errors()),
                ]);

                return null;
            }

            return (int) $id;
        } catch (Throwable $e) {
            log_message('error', 'AuditService: {message} in {file}:{line}', [
                'message' => $e->getMessage(),
                'file'    => $e->getFile(),
                'line'    => $e->getLine(),
            ]);

            return null;
        }
    }

    /**
     * @param array<string, mixed>|object $values
     */
    public function created(string $entity, int|string|null $entityId, array|object $values, ?int $userId = null): ?int
    {
        return $this->log(self::ACTION_CREATE, $entity, $entityId, null, $values, $userId);
    }

    /**
     * Records only the fields that actually changed. Nothing is written when
     * there are no changes (returns null).
     *
     * @param array<string, mixed>|object $before Full record before the update
     * @param array<string, mixed>|object $after  Full record after the update, or just the submitted changes
     */
    public function updated(string $entity, int|string|null $entityId, array|object $before, array|object $after, ?int $userId = null): ?int
    {
        [$old, $new] = $this->diff($this->normalize($before), $this->normalize($after));

        if ($old === [] && $new === []) {
            return null;
        }

        return $this->log(self::ACTION_UPDATE, $entity, $entityId, $old, $new, $userId);
    }

    /**
     * @param array<string, mixed>|object|null $values Record as it was before deletion
     */
    public function deleted(string $entity, int|string|null $entityId, array|object|null $values = null, ?int $userId = null): ?int
    {
        return $this->log(self::ACTION_DELETE, $entity, $entityId, $values, null, $userId);
    }

    /**
     * @param array<string, mixed>|object|null $values
     */
    public function restored(string $entity, int|string|null $entityId, array|object|null $values = null, ?int $userId = null): ?int
    {
        return $this->log(self::ACTION_RESTORE, $entity, $entityId, null, $values, $userId);
    }

    /**
     * @param array<string, mixed>|null $context Optional extra info (e.g. filters used)
     */
    public function viewed(string $entity, int|string|null $entityId = null, ?array $context = null, ?int $userId = null): ?int
    {
        return $this->log(self::ACTION_VIEW, $entity, $entityId, null, $context, $userId);
    }

    public function login(int $userId, ?array $context = null): ?int
    {
        return $this->log(self::ACTION_LOGIN, 'auth', $userId, null, $context, $userId);
    }

    public function logout(int $userId, ?array $context = null): ?int
    {
        return $this->log(self::ACTION_LOGOUT, 'auth', $userId, null, $context, $userId);
    }

    /**
     * @param string $identifier The username/email that was attempted (never the password)
     */
    public function loginFailed(string $identifier, ?string $reason = null): ?int
    {
        return $this->log(self::ACTION_FAILED, 'auth', null, null, array_filter([
            'identifier' => $identifier,
            'reason'     => $reason,
        ], static fn ($v) => $v !== null), null);
    }

    // ---------------------------------------------------------------------
    // Reading
    // ---------------------------------------------------------------------

    /**
     * Full history of one record, newest first.
     *
     * @return list<array<string, mixed>>
     */
    public function history(string $entity, int|string $entityId, int $limit = 100): array
    {
        return $this->query()->forEntity($entity, $entityId)->latestFirst()->findAll($limit);
    }

    /**
     * Everything a user did, newest first.
     *
     * @return list<array<string, mixed>>
     */
    public function byUser(int $userId, int $limit = 100): array
    {
        return $this->query()->forUser($userId)->latestFirst()->findAll($limit);
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function recent(int $limit = 50): array
    {
        return $this->query()->latestFirst()->findAll($limit);
    }

    /**
     * Paginated, filterable listing (for an admin audit screen).
     *
     * @param array{user_id?: int|string, action?: string, entity?: string, entity_id?: int|string, from?: string, to?: string} $filters
     *
     * @return array{data: list<array<string, mixed>>, pager: \CodeIgniter\Pager\Pager|null}
     */
    public function search(array $filters = [], int $perPage = 25, string $group = 'audit'): array
    {
        $model = $this->query();

        if (! empty($filters['user_id'])) {
            $model->forUser((int) $filters['user_id']);
        }
        if (! empty($filters['action'])) {
            $model->forAction((string) $filters['action']);
        }
        if (! empty($filters['entity'])) {
            $model->forEntity((string) $filters['entity'], $filters['entity_id'] ?? null);
        }

        $model->between($filters['from'] ?? null, $filters['to'] ?? null)->latestFirst();

        return [
            'data'  => $model->paginate($perPage, $group),
            'pager' => $model->pager,
        ];
    }

    /**
     * Fresh model instance for custom queries (avoids leaking query state
     * between calls on the shared service).
     */
    public function query(): AuditLogModel
    {
        return model(AuditLogModel::class, false);
    }

    // ---------------------------------------------------------------------
    // Internals
    // ---------------------------------------------------------------------

    /**
     * Returns [oldChanged, newChanged] containing only keys whose value differs.
     *
     * @param array<string, mixed> $before
     * @param array<string, mixed> $after
     *
     * @return array{0: array<string, mixed>, 1: array<string, mixed>}
     */
    protected function diff(array $before, array $after): array
    {
        $old = [];
        $new = [];

        foreach ($after as $key => $value) {
            if (in_array($key, $this->ignoredDiffKeys, true)) {
                continue;
            }

            $previous = $before[$key] ?? null;

            // Loose string comparison: DB returns "1" where the form submitted 1.
            if ($this->comparable($previous) !== $this->comparable($value)) {
                $old[$key] = $previous;
                $new[$key] = $value;
            }
        }

        return [$old, $new];
    }

    private function comparable(mixed $value): string
    {
        return is_array($value) ? (string) json_encode($value) : (string) ($value ?? "\0null");
    }

    /**
     * Converts arrays/entities/objects into a JSON-safe array with sensitive values masked.
     *
     * @return array<string, mixed>
     */
    protected function normalize(array|object|null $values): array
    {
        if ($values === null) {
            return [];
        }

        if (is_object($values)) {
            $values = match (true) {
                method_exists($values, 'toRawArray') => $values->toRawArray(),
                method_exists($values, 'toArray')    => $values->toArray(),
                $values instanceof JsonSerializable  => (array) $values->jsonSerialize(),
                default                              => get_object_vars($values),
            };
        }

        return $this->sanitize($values);
    }

    /**
     * @param array<array-key, mixed> $values
     *
     * @return array<array-key, mixed>
     */
    private function sanitize(array $values): array
    {
        $sensitive = array_map('strtolower', $this->sensitiveKeys);

        foreach ($values as $key => $value) {
            if (is_string($key) && in_array(strtolower($key), $sensitive, true)) {
                $values[$key] = self::MASK;

                continue;
            }

            $values[$key] = match (true) {
                is_array($value)                     => $this->sanitize($value),
                $value instanceof DateTimeInterface  => $value->format('Y-m-d H:i:s'),
                is_object($value)                    => $this->normalize($value) ?: ($value instanceof Stringable ? (string) $value : $value::class),
                is_resource($value)                  => '[resource]',
                default                              => $value,
            };
        }

        return $values;
    }

    protected function currentUserId(): ?int
    {
        try {
            if (! function_exists('auth')) {
                helper('auth');
            }

            $id = auth()->id();

            return $id === null ? null : (int) $id;
        } catch (Throwable) {
            return null;
        }
    }

    protected function ipAddress(): ?string
    {
        $request = $this->request();

        return $request instanceof IncomingRequest ? $request->getIPAddress() : null;
    }

    protected function userAgent(): ?string
    {
        $request = $this->request();

        if (! $request instanceof IncomingRequest) {
            return php_sapi_name() === 'cli' ? 'CLI' : null;
        }

        $agent = $request->getUserAgent()->getAgentString();

        return $agent === '' ? null : mb_substr($agent, 0, 500);
    }

    private function request(): ?RequestInterface
    {
        // Resolved lazily so the service can be created before the request exists.
        return $this->request ??= service('request');
    }
}
