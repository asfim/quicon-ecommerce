<?php

use Illuminate\Database\Migrations\Migration;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

return new class extends Migration
{
    private const PERMISSIONS = ['view-testimonials', 'create-testimonials', 'edit-testimonials', 'delete-testimonials'];

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissions = array_map(
            fn (string $name) => Permission::firstOrCreate(['name' => $name, 'guard_name' => 'admin']),
            self::PERMISSIONS,
        );

        Role::where(['name' => 'Super Admin', 'guard_name' => 'admin'])->first()?->givePermissionTo($permissions);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Permission::whereIn('name', self::PERMISSIONS)->where('guard_name', 'admin')->get()->each->delete();

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
};
