<?php

use Illuminate\Database\Seeder;
use App\Industry;

class IndustryTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Industry::truncate();

        $industry = array(
            array('ind_id' => '1','name' => 'accomodation / conference venues / restaurants','created_at' => '2020-04-04 07:04:24','updated_at' => '2020-04-04 07:04:24'),
            array('ind_id' => '2','name' => 'accounting','created_at' => '2020-04-04 07:04:24','updated_at' => '2020-04-04 07:04:24'),
            array('ind_id' => '3','name' => 'advertising / marketing / pr','created_at' => '2020-04-04 07:04:24','updated_at' => '2020-04-04 07:04:24'),
            array('ind_id' => '4','name' => 'agents / retailers / wholesalers','created_at' => '2020-04-04 07:04:24','updated_at' => '2020-04-04 07:04:24'),
            array('ind_id' => '5','name' => 'airconditing / refrigeration / ventilation','created_at' => '2020-04-04 07:04:24','updated_at' => '2020-04-04 07:04:24'),
            array('ind_id' => '6','name' => 'art / music / entertainment','created_at' => '2020-04-04 07:04:24','updated_at' => '2020-04-04 07:04:24'),
            array('ind_id' => '7','name' => 'attorneys','created_at' => '2020-04-04 07:04:24','updated_at' => '2020-04-04 07:04:24'),
            array('ind_id' => '8','name' => 'auctioneers / appraisers','created_at' => '2020-04-04 07:04:24','updated_at' => '2020-04-04 07:04:24'),
            array('ind_id' => '9','name' => 'automation / instrumentation','created_at' => '2020-04-04 07:04:24','updated_at' => '2020-04-04 07:04:24'),
            array('ind_id' => '10','name' => 'automotive incl accessories & components','created_at' => '2020-04-04 07:04:24','updated_at' => '2020-04-04 07:04:24'),
            array('ind_id' => '11','name' => 'banks / financial institutions','created_at' => '2020-04-04 07:04:24','updated_at' => '2020-04-04 07:04:24'),
            array('ind_id' => '12','name' => 'beauty / cosmetics / toiletries','created_at' => '2020-04-04 07:04:24','updated_at' => '2020-04-04 07:04:24'),
            array('ind_id' => '13','name' => 'building & cnstruction supplies','created_at' => '2020-04-04 07:04:24','updated_at' => '2020-04-04 07:04:24'),
            array('ind_id' => '14','name' => 'building & construction services','created_at' => '2020-04-04 07:04:24','updated_at' => '2020-04-04 07:04:24'),
            array('ind_id' => '15','name' => 'building & construction services (incl architects & quantity surveyors)','created_at' => '2020-04-04 07:04:24','updated_at' => '2020-04-04 07:04:24'),
            array('ind_id' => '16','name' => 'building / construction services incl architects & qs','created_at' => '2020-04-04 07:04:24','updated_at' => '2020-04-04 07:04:24'),
            array('ind_id' => '17','name' => 'building / construction supplies','created_at' => '2020-04-04 07:04:24','updated_at' => '2020-04-04 07:04:24'),
            array('ind_id' => '18','name' => 'buildong & construction services','created_at' => '2020-04-04 07:04:24','updated_at' => '2020-04-04 07:04:24'),
            array('ind_id' => '19','name' => 'business brokers','created_at' => '2020-04-04 07:04:24','updated_at' => '2020-04-04 07:04:24'),
            array('ind_id' => '20','name' => 'business consulting, accounting & taxation','created_at' => '2020-04-04 07:04:24','updated_at' => '2020-04-04 07:04:24'),
            array('ind_id' => '21','name' => 'business services / consultants','created_at' => '2020-04-04 07:04:24','updated_at' => '2020-04-04 07:04:24'),
            array('ind_id' => '22','name' => 'carbonated soft drinks','created_at' => '2020-04-04 07:04:24','updated_at' => '2020-04-04 07:04:24'),
            array('ind_id' => '23','name' => 'civil / consulting engineers','created_at' => '2020-04-04 07:04:24','updated_at' => '2020-04-04 07:04:24'),
            array('ind_id' => '24','name' => 'cleaning','created_at' => '2020-04-04 07:04:24','updated_at' => '2020-04-04 07:04:24'),
            array('ind_id' => '25','name' => 'dairy','created_at' => '2020-04-04 07:04:24','updated_at' => '2020-04-04 07:04:24'),
            array('ind_id' => '26','name' => 'development / service organisation','created_at' => '2020-04-04 07:04:24','updated_at' => '2020-04-04 07:04:24'),
            array('ind_id' => '27','name' => 'education / training','created_at' => '2020-04-04 07:04:24','updated_at' => '2020-04-04 07:04:24'),
            array('ind_id' => '28','name' => 'electrical / electronic equipment & supplies','created_at' => '2020-04-04 07:04:24','updated_at' => '2020-04-04 07:04:24'),
            array('ind_id' => '29','name' => 'employment agencies & consultants','created_at' => '2020-04-04 07:04:24','updated_at' => '2020-04-04 07:04:24'),
            array('ind_id' => '30','name' => 'energy / alternative energy solutions','created_at' => '2020-04-04 07:04:24','updated_at' => '2020-04-04 07:04:24'),
            array('ind_id' => '31','name' => 'engineering / supplies','created_at' => '2020-04-04 07:04:24','updated_at' => '2020-04-04 07:04:24'),
            array('ind_id' => '32','name' => 'environmental consultants','created_at' => '2020-04-04 07:04:24','updated_at' => '2020-04-04 07:04:24'),
            array('ind_id' => '33','name' => 'estate agents / property development & management','created_at' => '2020-04-04 07:04:24','updated_at' => '2020-04-04 07:04:24'),
            array('ind_id' => '34','name' => 'event & exhibition services','created_at' => '2020-04-04 07:04:24','updated_at' => '2020-04-04 07:04:24'),
            array('ind_id' => '35','name' => 'event management / interior design / decor','created_at' => '2020-04-04 07:04:24','updated_at' => '2020-04-04 07:04:24'),
            array('ind_id' => '36','name' => 'financial services / insurance','created_at' => '2020-04-04 07:04:24','updated_at' => '2020-04-04 07:04:24'),
            array('ind_id' => '37','name' => 'fire & safety products / security services','created_at' => '2020-04-04 07:04:24','updated_at' => '2020-04-04 07:04:24'),
            array('ind_id' => '38','name' => 'food / beverage / tobacco','created_at' => '2020-04-04 07:04:24','updated_at' => '2020-04-04 07:04:24'),
            array('ind_id' => '39','name' => 'forestry / forest products','created_at' => '2020-04-04 07:04:24','updated_at' => '2020-04-04 07:04:24'),
            array('ind_id' => '40','name' => 'freight & logistics / transport / warehousing','created_at' => '2020-04-04 07:04:24','updated_at' => '2020-04-04 07:04:24'),
            array('ind_id' => '41','name' => 'funeral services','created_at' => '2020-04-04 07:04:24','updated_at' => '2020-04-04 07:04:24'),
            array('ind_id' => '42','name' => 'furniture / office equipment','created_at' => '2020-04-04 07:04:24','updated_at' => '2020-04-04 07:04:24'),
            array('ind_id' => '43','name' => 'gas / fuel wholesaler','created_at' => '2020-04-04 07:04:24','updated_at' => '2020-04-04 07:04:24'),
            array('ind_id' => '44','name' => 'honorary life member','created_at' => '2020-04-04 07:04:24','updated_at' => '2020-04-04 07:04:24'),
            array('ind_id' => '45','name' => 'hospitality','created_at' => '2020-04-04 07:04:24','updated_at' => '2020-04-04 07:04:24'),
            array('ind_id' => '46','name' => 'household chemicals','created_at' => '2020-04-04 07:04:24','updated_at' => '2020-04-04 07:04:24'),
            array('ind_id' => '47','name' => 'information technology / computers','created_at' => '2020-04-04 07:04:24','updated_at' => '2020-04-04 07:04:24'),
            array('ind_id' => '48','name' => 'investigation & protection services','created_at' => '2020-04-04 07:04:24','updated_at' => '2020-04-04 07:04:24'),
            array('ind_id' => '49','name' => 'jewellery manufacture / design / retail','created_at' => '2020-04-04 07:04:24','updated_at' => '2020-04-04 07:04:24'),
            array('ind_id' => '50','name' => 'laboratory / medical supplies','created_at' => '2020-04-04 07:04:24','updated_at' => '2020-04-04 07:04:24'),
            array('ind_id' => '51','name' => 'luggage / travel accessories','created_at' => '2020-04-04 07:04:24','updated_at' => '2020-04-04 07:04:24'),
            array('ind_id' => '52','name' => 'machinery / equipment / supplies','created_at' => '2020-04-04 07:04:24','updated_at' => '2020-04-04 07:04:24'),
            array('ind_id' => '53','name' => 'manufacturing - general','created_at' => '2020-04-04 07:04:24','updated_at' => '2020-04-04 07:04:24'),
            array('ind_id' => '54','name' => 'marketing, event management and catering','created_at' => '2020-04-04 07:04:24','updated_at' => '2020-04-04 07:04:24'),
            array('ind_id' => '55','name' => 'media / publishing','created_at' => '2020-04-04 07:04:24','updated_at' => '2020-04-04 07:04:24'),
            array('ind_id' => '56','name' => 'medical aid / healthcare services','created_at' => '2020-04-04 07:04:24','updated_at' => '2020-04-04 07:04:24'),
            array('ind_id' => '57','name' => 'metal incl manufacturers','created_at' => '2020-04-04 07:04:24','updated_at' => '2020-04-04 07:04:24'),
            array('ind_id' => '58','name' => 'non-profit / csi','created_at' => '2020-04-04 07:04:24','updated_at' => '2020-04-04 07:04:24'),
            array('ind_id' => '59','name' => 'npo / csi','created_at' => '2020-04-04 07:04:24','updated_at' => '2020-04-04 07:04:24'),
            array('ind_id' => '60','name' => 'office automation','created_at' => '2020-04-04 07:04:24','updated_at' => '2020-04-04 07:04:24'),
            array('ind_id' => '61','name' => 'paper / print / packaging','created_at' => '2020-04-04 07:04:24','updated_at' => '2020-04-04 07:04:24'),
            array('ind_id' => '62','name' => 'photography / products / accessories','created_at' => '2020-04-04 07:04:24','updated_at' => '2020-04-04 07:04:24'),
            array('ind_id' => '63','name' => 'port authority','created_at' => '2020-04-04 07:04:24','updated_at' => '2020-04-04 07:04:24'),
            array('ind_id' => '64','name' => 'retail','created_at' => '2020-04-04 07:04:24','updated_at' => '2020-04-04 07:04:24'),
            array('ind_id' => '65','name' => 'sanitation / hygiene / waste management','created_at' => '2020-04-04 07:04:24','updated_at' => '2020-04-04 07:04:24'),
            array('ind_id' => '66','name' => 'seeds / fertilizer / chemicals','created_at' => '2020-04-04 07:04:24','updated_at' => '2020-04-04 07:04:24'),
            array('ind_id' => '67','name' => 'services','created_at' => '2020-04-04 07:04:24','updated_at' => '2020-04-04 07:04:24'),
            array('ind_id' => '68','name' => 'sport / recreation','created_at' => '2020-04-04 07:04:24','updated_at' => '2020-04-04 07:04:24'),
            array('ind_id' => '69','name' => 'telecommunication / equipment','created_at' => '2020-04-04 07:04:24','updated_at' => '2020-04-04 07:04:24'),
            array('ind_id' => '70','name' => 'textiles / allied products & services','created_at' => '2020-04-04 07:04:24','updated_at' => '2020-04-04 07:04:24'),
            array('ind_id' => '71','name' => 'toilet paper','created_at' => '2020-04-04 07:04:24','updated_at' => '2020-04-04 07:04:24'),
            array('ind_id' => '72','name' => 'tourism / travel','created_at' => '2020-04-04 07:04:24','updated_at' => '2020-04-04 07:04:24'),
            array('ind_id' => '73','name' => 'transport','created_at' => '2020-04-04 07:04:24','updated_at' => '2020-04-04 07:04:24'),
            array('ind_id' => '74','name' => 'wind turbines','created_at' => '2020-04-04 07:04:24','updated_at' => '2020-04-04 07:04:24'),
            array('ind_id' => '75','name' => 'unknown','created_at' => '2020-04-04 07:04:24','updated_at' => '2020-04-04 07:04:24')
          );

        Industry::insert($industry);
    }
}
