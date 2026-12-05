<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Business extends Model
{
    use SoftDeletes;
    protected $primaryKey = 'buss_id';
    protected $table = 'business';

    protected $fillable = ["bid", "mem_code", "cat", "company_name",
    "registered_name", "previous_company_name", "structure", "old_category",
    "category", "company_registration_nr", "vat_registration_nr", "BEE_Level",
    "postal_Address1", "postal_Address2", "city_town", "postal_code",
    "physical_Address1", "physical_Address2", "suburb", "city", "website",
    "contact_numb", "fax_num", "main_email_Contact", "other_email1", "other_email2",
    "sector_classification", "industry", "type_of_business", "description",
    "branded_products", "business_directory", "month_joined", "year_joined",
    "last_updated", "cert_no", "year_paid", "comments", "active"];

    public function industry(){
        return $this->belongsTo('App\Industry');
    }

    public function busstype(){
        return $this->belongsTo('App\BussType');
    }

    public function sector(){
        return $this->belongsTo('App\Sector');
    }

    public function member(){
        return $this->hasMany('App\Member', 'bid');
    }
}
