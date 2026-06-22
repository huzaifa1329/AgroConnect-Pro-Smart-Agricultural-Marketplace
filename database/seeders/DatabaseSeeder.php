<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\DeliveryZone;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'     => 'Admin User',
            'email'    => 'admin@agro.com',
            'password' => Hash::make('admin123'),
            'role'     => 'admin',
            'status'   => 'active',
        ]);

        $zones = [
            ['name'=>'Zone A','city'=>'Lahore'],
            ['name'=>'Zone B','city'=>'Karachi'],
            ['name'=>'Zone C','city'=>'Islamabad'],
            ['name'=>'Zone D','city'=>'Multan'],
        ];
        foreach ($zones as $zone) {
            DeliveryZone::create($zone);
        }
    }
}