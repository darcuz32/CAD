<?php

namespace Config;

use App\Models\AuditLogModel;
use App\Models\UserModel;
use App\Services\AuditService;
use App\Services\IncidentService;
use App\Services\RbacService;
use App\Services\UserAdminService;
use CodeIgniter\Config\BaseService;

/**
 * Services Configuration file.
 *
 * Services are simply other classes/libraries that the system uses
 * to do its job. This is used by CodeIgniter to allow the core of the
 * framework to be swapped out easily without affecting the usage within
 * the rest of your application.
 *
 * This file holds any application-specific services, or service overrides
 * that you might need. An example has been included with the general
 * method format you should use for your service methods. For more examples,
 * see the core Services file at system/Config/Services.php.
 */
class Services extends BaseService
{
    /*
     * public static function example($getShared = true)
     * {
     *     if ($getShared) {
     *         return static::getSharedInstance('example');
     *     }
     *
     *     return new \CodeIgniter\Example();
     * }
     */

    /**
     * Application audit trail (table: audit_logs).
     *
     * Usage: service('audit')->updated('users', $id, $before, $after);
     */
    public static function audit(bool $getShared = true): AuditService
    {
        if ($getShared) {
            return static::getSharedInstance('audit');
        }

        return new AuditService(model(AuditLogModel::class, false));
    }

    /**
     * Dynamic roles and per-user permissions (see App\Services\RbacService).
     *
     * Usage: service('rbac')->userCan($userId, 'users.edit');
     */
    public static function rbac(bool $getShared = true): RbacService
    {
        if ($getShared) {
            return static::getSharedInstance('rbac');
        }

        return new RbacService(db_connect());
    }

    /**
     * Alta de incidentes y generación de folios (see App\Services\IncidentService).
     */
    public static function incidentService(bool $getShared = true): IncidentService
    {
        if ($getShared) {
            return static::getSharedInstance('incidentService');
        }

        return new IncidentService(db_connect());
    }

    /**
     * Creating, editing and deleting users (see App\Services\UserAdminService).
     */
    public static function userAdmin(bool $getShared = true): UserAdminService
    {
        if ($getShared) {
            return static::getSharedInstance('userAdmin');
        }

        return new UserAdminService(model(UserModel::class), service('rbac'), db_connect());
    }
}
