<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'name'=>'superadmin',
                'email'=>'superadmin@gmail.com',
                'password'=> Hash::make('superadmin'),
                'nup_nip'=> '-',
                'role'=> 'superadmin',
                'is_aktive'=> true,
            ],
            [
                'name'=>'admin',
                'email'=>'admin@gmail.com',
                'password'=> Hash::make('admin'),
                'nup_nip'=> '-',
                'role'=> 'admin',
                'is_aktive'=> true,
            ],
            [
                'name'=>'Dr. Army Trilidia Devega, S.Kom, M.Pd.T',
                'email'=>'army@uis.ac.id',
                'password'=> Hash::make('ubahsaya'),
                'nup_nip'=> '7771019694',
                'role'=> 'ketua sistem informasi',
                'is_aktive'=> true,
            ],
            [
                'name'=>'Dr. Albertus Laurensius S, ST., M.MT., IPM',
                'email'=>'abyan@uis.ac.id',
                'password'=> Hash::make('ubahsaya'),
                'nup_nip'=> '7770517644',
                'role'=> 'ketua perkapalan',
                'is_aktive'=> true,
            ],
        ];
        foreach($users as $user){
            User::create($user);
        }
    }
}
