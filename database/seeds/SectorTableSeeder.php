<?php

use Illuminate\Database\Seeder;
use App\Sector;

class SectorTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Sector::truncate();
        $sector = array(
            array('sec_id' => '1','name' => 'accomodation','created_at' => '2020-04-04 07:01:42','updated_at' => '2020-04-04 07:01:42'),
            array('sec_id' => '2','name' => 'agricultural (agri seta)','created_at' => '2020-04-04 07:01:42','updated_at' => '2020-04-04 07:01:42'),
            array('sec_id' => '3','name' => 'banking (bank seta)','created_at' => '2020-04-04 07:01:42','updated_at' => '2020-04-04 07:01:42'),
            array('sec_id' => '4','name' => 'chemical industries (chieta)','created_at' => '2020-04-04 07:01:42','updated_at' => '2020-04-04 07:01:42'),
            array('sec_id' => '5','name' => 'clothing, textiles, footwear & leather (ctfl)','created_at' => '2020-04-04 07:01:42','updated_at' => '2020-04-04 07:01:42'),
            array('sec_id' => '6','name' => 'construction (ceta)','created_at' => '2020-04-04 07:01:42','updated_at' => '2020-04-04 07:01:42'),
            array('sec_id' => '7','name' => 'construction (ceta), built environment professionals','created_at' => '2020-04-04 07:01:42','updated_at' => '2020-04-04 07:01:42'),
            array('sec_id' => '8','name' => 'education, training & development (etdp)','created_at' => '2020-04-04 07:01:42','updated_at' => '2020-04-04 07:01:42'),
            array('sec_id' => '9','name' => 'energy (eseta)','created_at' => '2020-04-04 07:01:42','updated_at' => '2020-04-04 07:01:42'),
            array('sec_id' => '10','name' => 'financial & accounting services (fasset)','created_at' => '2020-04-04 07:01:42','updated_at' => '2020-04-04 07:01:42'),
            array('sec_id' => '11','name' => 'food & beverage industry (foodbev)','created_at' => '2020-04-04 07:01:42','updated_at' => '2020-04-04 07:01:42'),
            array('sec_id' => '12','name' => 'forestry industry (fieta)','created_at' => '2020-04-04 07:01:42','updated_at' => '2020-04-04 07:01:42'),
            array('sec_id' => '13','name' => 'health & welfare (h&w seta)','created_at' => '2020-04-04 07:01:42','updated_at' => '2020-04-04 07:01:42'),
            array('sec_id' => '14','name' => 'information systems, electronics & telecommunication technologies (isett)','created_at' => '2020-04-04 07:01:42','updated_at' => '2020-04-04 07:01:42'),
            array('sec_id' => '15','name' => 'insurance (inseta)','created_at' => '2020-04-04 07:01:42','updated_at' => '2020-04-04 07:01:42'),
            array('sec_id' => '16','name' => 'local government (lgseta)','created_at' => '2020-04-04 07:01:42','updated_at' => '2020-04-04 07:01:42'),
            array('sec_id' => '17','name' => 'manufacturing, engineering & related services (merseta)','created_at' => '2020-04-04 07:01:42','updated_at' => '2020-04-04 07:01:42'),
            array('sec_id' => '18','name' => 'media, advertising, publishing, printing & packaging (mapp)','created_at' => '2020-04-04 07:01:42','updated_at' => '2020-04-04 07:01:42'),
            array('sec_id' => '19','name' => 'mining qualifications authority (mqa)','created_at' => '2020-04-04 07:01:42','updated_at' => '2020-04-04 07:01:42'),
            array('sec_id' => '20','name' => 'public service sector (pseta)','created_at' => '2020-04-04 07:01:42','updated_at' => '2020-04-04 07:01:42'),
            array('sec_id' => '21','name' => 'safety & security (sas seta)','created_at' => '2020-04-04 07:01:42','updated_at' => '2020-04-04 07:01:42'),
            array('sec_id' => '22','name' => 'sector classification','created_at' => '2020-04-04 07:01:42','updated_at' => '2020-04-04 07:01:42'),
            array('sec_id' => '23','name' => 'services (services seta)','created_at' => '2020-04-04 07:01:42','updated_at' => '2020-04-04 07:01:42'),
            array('sec_id' => '24','name' => 'tourism & hospitality (theta)','created_at' => '2020-04-04 07:01:42','updated_at' => '2020-04-04 07:01:42'),
            array('sec_id' => '25','name' => 'transport (teta)','created_at' => '2020-04-04 07:01:42','updated_at' => '2020-04-04 07:01:42'),
            array('sec_id' => '26','name' => 'wholesale, distribution & retail (w&r seta)','created_at' => '2020-04-04 07:01:42','updated_at' => '2020-04-04 07:01:42'),
            array('sec_id' => '27','name' => 'unknown','created_at' => '2020-04-04 07:01:42','updated_at' => '2020-04-04 07:01:42')
        );

        Sector::insert($sector);
    }
}
