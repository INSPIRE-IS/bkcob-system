<?php

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
		Eloquent::unguard();

		//disable foreign key check for this connection before running seeders
		DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        $this->call(RolesTableSeeder::class); // class:
        $this->call(UsersTableSeeder::class);
        $this->call(BussTypeTableSeeder::class);
        $this->call(ContactRoleTableSeeder::class);
        $this->call(CreateGroupMemberTableSeeder::class);
        $this->call(FcmGroupTableSeeder::class);
        $this->call(IndustryTableSeeder::class);
        $this->call(SectorTableSeeder::class);
        $this->call(BusinessTableSeeder::class);
        $this->call(CreateMembersTableSeeder::class);

		// supposed to only apply to a single connection and reset it's self
		// but I like to explicitly undo what I've done for clarity
		DB::statement('SET FOREIGN_KEY_CHECKS=1;');
    }
}
