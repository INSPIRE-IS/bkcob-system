<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Sector extends Model
{
    use SoftDeletes;
    protected $primaryKey = 'sec_id';
    protected $table = 'sector';

    protected $fillable = ["sec_id", "name"];
}
