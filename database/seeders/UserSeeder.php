<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Faker\factory as Faker;
class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $facker = Faker::create();
        for($i=0; $i<=100; $i++){
        $user = new User;
         $user->name = $facker->name;
         $user->email = $facker->unique()->safeEmail;
         $user->password = $facker->password;
         $user->phone = $facker->phoneNumber;
         $user->address = $facker->address;
         $user->gender = 'Male';
         $user->save();
    }

    }
}
