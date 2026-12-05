<?php

use Illuminate\Database\Seeder;
use App\FcmGroup;

class FcmGroupTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        FcmGroup::truncate();
        $fcm_group = array(
            array('g_id' => '1','name' => 'developer','created_at' => '2020-10-10 06:05:01','updated_at' => '2020-10-10 06:05:01'),
            array('g_id' => '2','name' => 'designer','created_at' => '2020-10-10 06:05:01','updated_at' => '2020-10-10 06:05:01'),
            array('g_id' => '3','name' => 'active','created_at' => '2020-10-10 06:05:01','updated_at' => '2020-10-10 06:05:01'),
            array('g_id' => '4','name' => 'all','created_at' => '2020-10-10 06:05:01','updated_at' => '2020-10-10 06:05:01')
        );
        FcmGroup::insert($fcm_group);
    }
}
