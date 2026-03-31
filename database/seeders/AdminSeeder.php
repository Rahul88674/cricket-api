<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;

class AdminSeeder extends Seeder
{
    public function run()
    {
        Admin::create([
            'name'     => 'Cricket Admin',
            'email'    => 'admin@cricket.com',
            'password' => Hash::make('admin123'),
        ]);

        echo "✅ Admin created!\n";
        echo "📧 Email: admin@cricket.com\n";
        echo "🔑 Password: admin123\n";
    }
}
