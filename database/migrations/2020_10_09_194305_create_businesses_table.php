<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBusinessesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('business', function (Blueprint $table) {
            $table->bigIncrements('buss_id');
            $table->string('bid')->nullable();
            $table->string('mem_code')->nullable();
            $table->string('cat')->nullable();
            $table->string('company_name')->nullable();
            $table->string('registered_name')->nullable();
            $table->string('previous_company_name')->nullable();
            $table->string('structure')->nullable();
            $table->string('old_category')->nullable();
            $table->string('category')->nullable();
            $table->string('company_registration_nr')->nullable();
            $table->string('vat_registration_nr')->nullable();
            $table->string('BEE_Level')->nullable();
            $table->string('postal_Address1')->nullable();
            $table->string('postal_Address2')->nullable();
            $table->string('city_town')->nullable();
            $table->string('postal_code')->nullable();
            $table->string('physical_Address1')->nullable();
            $table->string('physical_Address2')->nullable();
            $table->string('suburb')->nullable();
            $table->string('city')->nullable();
            $table->string('website')->nullable();
            $table->string('contact_numb')->nullable();
            $table->string('fax_num')->nullable();
            $table->string('main_email_Contact')->nullable();
            $table->string('other_email1')->nullable();
            $table->string('other_email2')->nullable();
            $table->foreignId('sector_classification')->references('sec_id')->on('sector');
            $table->foreignId('industry')->references('ind_id')->on('industry');
            $table->foreignId('type_of_business')->references('bt_id')->on('buss_type');
            $table->longText('description')->nullable();
            $table->longText('branded_products')->nullable();
            $table->string('business_directory')->nullable();
            $table->string('month_joined')->nullable();
            $table->string('year_joined')->nullable();
            $table->string('last_updated')->nullable();
            $table->string('cert_no')->nullable();
            $table->string('year_paid')->nullable();
            $table->longText('comments')->nullable();
            $table->string('active')->default(1);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('business');
    }
}
