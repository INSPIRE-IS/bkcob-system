<?php

use Illuminate\Database\Seeder;
use App\GroupMember;

class CreateGroupMemberTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        GroupMember::truncate();

        $group_member = array(
        array('gm_id' => '1','g_id' => '1','mem_id' => '1385','created_at' => '2020-10-10 06:09:16','updated_at' => '2020-10-10 06:09:16'),
        array('gm_id' => '2','g_id' => '2','mem_id' => '1386','created_at' => '2020-10-10 06:09:16','updated_at' => '2020-10-10 06:09:16')
        );

        GroupMember::insert($group_member);
    }
}
