<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

      Permission::firstOrCreate(['name' => 'manage barang']);
Permission::firstOrCreate(['name' => 'view barang']);
Permission::firstOrCreate(['name' => 'delete barang']);
Permission::firstOrCreate(['name' => 'view kategori']);
Permission::firstOrCreate(['name' => 'manage kategori']);
Permission::firstOrCreate(['name' => 'view lokasi']);
Permission::firstOrCreate(['name' => 'manage lokasi']);

        $petugasRole = Role::create(['name' => 'petugas']);
        $adminRole = Role::create(['name' => 'admin']);

        $petugasRole->givePermissionTo([
            'manage barang',
            'view barang',
            'view lokasi'
        ]);

        $adminRole->givePermissionTo(Permission::all());
    }
}
