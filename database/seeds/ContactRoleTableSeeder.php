<?php

use Illuminate\Database\Seeder;
use App\ContactRole;

class ContactRoleTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        ContactRole::truncate();
        $contact_role = array(
            array('cr_id' => '1','name' => 'Main / Senior Contact Person','created_at' => '2020-04-05 10:09:56','updated_at' => '2020-10-10 06:02:10'),
            array('cr_id' => '2','name' => 'Key Contact Person','created_at' => '2020-04-05 10:09:56','updated_at' => '2020-10-10 06:02:10'),
            array('cr_id' => '3','name' => 'Secondary Contact Person','created_at' => '2020-04-05 10:09:56','updated_at' => '2020-10-10 06:02:10'),
            array('cr_id' => '4','name' => 'Accounts Contact Person','created_at' => '2020-04-05 10:09:56','updated_at' => '2020-10-10 06:02:10'),
            array('cr_id' => '5','name' => 'HR Contact Person','created_at' => '2020-04-05 10:09:56','updated_at' => '2020-10-10 06:02:10'),
            array('cr_id' => '6','name' => 'Marketing Contact Person','created_at' => '2020-04-05 10:09:56','updated_at' => '2020-10-10 06:02:10'),
            array('cr_id' => '7','name' => 'undefined','created_at' => '2020-04-05 10:09:56','updated_at' => '2020-10-10 06:02:10')
          );
          ContactRole::insert($contact_role);
    }
}
