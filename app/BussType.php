<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BussType extends Model
{
    use SoftDeletes;
    protected $primaryKey = 'bt_id';
    protected $table = 'buss_type';

    protected $fillable = ["name"];
}
