<?php

use Illuminate\Database\Seeder;
use App\BussType;

class BussTypeTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        BussType::truncate();
        $buss_type = array(
            array('bt_id' => '1','name' => 'accounting','created_at' => '2020-04-04 07:03:52','updated_at' => '2020-10-10 05:59:38'),
            array('bt_id' => '2','name' => 'bnb','created_at' => '2020-04-04 07:03:52','updated_at' => '2020-10-10 05:59:38'),
            array('bt_id' => '3','name' => 'consultant','created_at' => '2020-04-04 07:03:52','updated_at' => '2020-10-10 05:59:38'),
            array('bt_id' => '4','name' => 'distributor','created_at' => '2020-04-04 07:03:52','updated_at' => '2020-10-10 05:59:38'),
            array('bt_id' => '5','name' => 'engineering','created_at' => '2020-04-04 07:03:52','updated_at' => '2020-10-10 05:59:38'),
            array('bt_id' => '6','name' => 'exporter','created_at' => '2020-04-04 07:03:52','updated_at' => '2020-10-10 05:59:38'),
            array('bt_id' => '7','name' => 'importer','created_at' => '2020-04-04 07:03:52','updated_at' => '2020-10-10 05:59:38'),
            array('bt_id' => '8','name' => 'manufacturer','created_at' => '2020-04-04 07:03:52','updated_at' => '2020-10-10 05:59:38'),
            array('bt_id' => '9','name' => 'marine aquaculture','created_at' => '2020-04-04 07:03:52','updated_at' => '2020-10-10 05:59:38'),
            array('bt_id' => '10','name' => 'plastic manufacturers','created_at' => '2020-04-04 07:03:52','updated_at' => '2020-10-10 05:59:38'),
            array('bt_id' => '11','name' => 'professional','created_at' => '2020-04-04 07:03:52','updated_at' => '2020-10-10 05:59:38'),
            array('bt_id' => '12','name' => 'quarry','created_at' => '2020-04-04 07:03:52','updated_at' => '2020-10-10 05:59:38'),
            array('bt_id' => '13','name' => 'retailer','created_at' => '2020-04-04 07:03:52','updated_at' => '2020-10-10 05:59:38'),
            array('bt_id' => '14','name' => 'retailer & manufacturing','created_at' => '2020-04-04 07:03:52','updated_at' => '2020-10-10 05:59:38'),
            array('bt_id' => '15','name' => 'services','created_at' => '2020-04-04 07:03:52','updated_at' => '2020-10-10 05:59:38'),
            array('bt_id' => '16','name' => 'wholesaler','created_at' => '2020-04-04 07:03:52','updated_at' => '2020-10-10 05:59:38')
          );

        BussType::insert($buss_type);
    }
}
