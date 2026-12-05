<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ContactRole extends Model
{
    use SoftDeletes;
    protected $primaryKey = 'cr_id';
    protected $table = 'contact_role';

    protected $fillable = ["name"];
}
