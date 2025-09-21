<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Models\User;
use Illuminate\Support\Str;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // reset cache permission/role (opsional aman)
        app()->make(\Spatie\Permission\PermissionRegistrar::class)->forgetCachedPermissions();

        // 1) Buat permissions (contoh – sesuaikan kebutuhan)
        $perms = [
            'manage users',
            'manage posts',
            'view admin dashboard',
        ];
        foreach ($perms as $p) {
            Permission::firstOrCreate(['name' => $p]);
        }

        // 2) Buat roles
        $super = Role::firstOrCreate(['name' => 'super-admin']);
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $user  = Role::firstOrCreate(['name' => 'user']);

        // 3) Beri permissions ke role (contoh)
        $super->syncPermissions(Permission::all());
        $admin->syncPermissions(['manage posts', 'view admin dashboard']);
        // role 'user' dibiarkan tanpa permission khusus (atau tambah sesuai kebutuhan)

        // 4) (Opsional) Tetapkan super-admin ke akun tertentu
        if ($owner = User::where('email', 'youremail@domain.com')->first()) {
            $owner->syncRoles(['super-admin']);
        }

        $admin = \App\Models\User::firstOrCreate(
    ['email' => 'admin@admin.com'], // kunci unik
    [
        'name' => 'Admin',
        'email_verified_at' => now(),
        'password' => bcrypt('password'), // ganti sesuai keinginan
        'remember_token' => Str::random(10),
    ]
);
$admin->assignRole('super-admin');

    }
}
