<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class UserSeederTable extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void {

        DB::table('users')->insert([


            // SupperAdmin
            [
                'name'         => 'SupperAdmin',
                'username'      => 'supperadmin',
                'email'         => 'supperadmin@gmail.com',
                'password'      => Hash::make('123456789'),
                'role'          => 'supper_admin',
                'type'          => '1',
                'status'        => '1',
                'phone'        => '01537472075',
                'photo'        => 'upload/no_image.png',
            ],


            // Admin
            [
                'name'         => 'Admin',
                'username'      => 'admin',
                'email'         => 'admin@gmail.com',
                'password'      => Hash::make('1234567'),
                'role'          => 'admin',
                'type'          => '2',
                'status'        => '1',
                'phone'        => '01537472075',
                'photo'        => 'upload/no_image.png',
            ],

            // Instructor

            [
                'name'         => 'Manager',
                'username'      => 'manager',
                'email'         => 'manager@gmail.com',
                'password'      => Hash::make('123456'),
                'role'          => 'manager',
                'type'          => '3',
                'status'        => '1',
                'phone'        => '01537472075',
                'photo'        => 'upload/no_image.png',
            ],

            // User

            [
                'name'         => 'User',
                'username'      => 'user',
                'email'         => 'user@gmail.com',
                'password'      => Hash::make('123456'),
                'role'          => 'user',
                'type'          => '0',
                'status'        => '1',
                'phone'        => '01537472075',
                'photo'        => 'upload/no_image.png',
            ]

        ]);

    }
}
