<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. إنشاء حساب المدير (Admin)
        // هذا الحساب يملك صلاحية الدخول للوحة التحكم لأن usertype = admin
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('12345678'),
            'usertype' => 'admin', // المفتاح السحري للدخول
        ]);

        // 2. إنشاء حساب مستخدم عادي (Customer)
        // هذا الحساب لا يمكنه دخول لوحة التحكم
        User::create([
            'name' => 'Regular Customer',
            'email' => 'user@gmail.com',
            'password' => Hash::make('12345678'),
            'usertype' => 'user',
        ]);

        // 3. استدعاء باقي البيانات (المنتجات والأقسام)
        $this->call(StoreSeeder::class);
    }
}
