<?php

namespace Database\Seeders;

use App\Enums\UserTypeEnum;
use App\Models\User;
use Illuminate\Database\Seeder;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $user = User::create([
            'name' => 'super_admin',
            'email' => 'super_admin@app.com',
            'password' => bcrypt('password'),
            'type' => 'super_admin',
        ]);

        $user->addRole('super_admin');

        $users = [
            [
                'name' => 'user 1',
                'email' => 'user1@app.com',
                'password' => bcrypt('password'),
                'type' => UserTypeEnum::ADMIN->value,
                'tenant_id' => 1,
            ],
            [
                'name' => 'user 2',
                'email' => 'user2@app.com',
                'password' => bcrypt('password'),
                'type' => UserTypeEnum::USER->value,
                'tenant_id' => 1
            ],
        ];

        foreach ($users as $user) {

            $user = User::create($user);

            $user->addRole($user->type);

        }//end of foreach

    }//end of run

}//end of seeder
