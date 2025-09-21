<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\RolePelayan;

class RolePelayanSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            'Singer',
            'Pemusik',
            'Usher',
            'Multimedia',
            'Sound Man',
        ];

        foreach ($roles as $role) {
            RolePelayan::firstOrCreate(['nama_role' => $role]);
        }
    }
}
