<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Admin extends Authenticatable
{
    use HasFactory;

    protected $guard = 'admin';

    protected $fillable = [
        'vendor_id',
        'name',
        'role',
        'mobile',
        'email',
        'password',
        'image',
        'permissions',
        'status',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'permissions' => 'array',
        'status' => 'boolean',
        'password' => 'hashed',
    ];

    public function vendorProfile()
    {
        return $this->hasOne(VendorProfile::class);
    }

    public function products()
    {
        return $this->hasMany(Product::class, 'admin_id');
    }

    public function hasPermission(string $module, string $action): bool
    {
        if ($this->isSuperadmin()) {
            return true;
        }

        $level = $this->permissionLevel($module);
        if ($level === null) {
            return false;
        }

        return match ($action) {
            'view' => in_array($level, ['view', 'edit', 'full'], true),
            'edit' => in_array($level, ['edit', 'full'], true),
            'full', 'delete' => $level === 'full',
            default => false,
        };
    }

    public function isSuperadmin(): bool
    {
        return $this->role === 'superadmin';
    }

    public function isSubadmin(): bool
    {
        return $this->role === 'subadmin';
    }

    public function isVendor(): bool
    {
        return $this->role === 'vendor';
    }

    public function isActive(): bool
    {
        return (bool) $this->status;
    }

    public function isApprovedVendor(): bool
    {
        return $this->isVendor() && $this->isActive();
    }

    public function permissionLevel(string $module): ?string
    {
        if ($this->isSuperadmin()) {
            return 'full';
        }

        $permissions = $this->permissions ?? [];
        $permissionData = $permissions[$module] ?? null;
        if (!$permissionData || !is_array($permissionData)) {
            return null;
        }

        if (!empty($permissionData['full'])) {
            return 'full';
        }

        if (!empty($permissionData['edit'])) {
            return 'edit';
        }

        if (!empty($permissionData['view'])) {
            return 'view';
        }

        return null;
    }

    public function hasAnyModuleAccess(string $module): bool
    {
        return $this->permissionLevel($module) !== null;
    }

    public function hasFullAccessForModules(array $modules): bool
    {
        if ($this->isSuperadmin()) {
            return true;
        }

        foreach ($modules as $module) {
            if ($this->permissionLevel($module) !== 'full') {
                return false;
            }
        }

        return true;
    }
}
