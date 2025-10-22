<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        $pwd = Hash::make('password');
        $users = [
            [
                'name'=>'Godwin Abenege',
                'email'=>'goabenege@ksukabba.edu.ng',
                'phone'=>'08035920193',
                'title'=>'Mr',
                'role'=>'admin',
                'password'=>$pwd
            ],
            [
                'name'=>'Sam Peter',
                'email'=>'sam@gmail.com',
                'phone'=>'08035920194',
                'title'=>'Mr',
                'role'=>'author',
                'password'=>$pwd
            ]
        ];
        foreach ($users as $user) {
            User::create($user);
        }
    }
}
