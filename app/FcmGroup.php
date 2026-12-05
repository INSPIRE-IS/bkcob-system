<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FcmGroup extends Model
{
    use SoftDeletes;
    protected $primaryKey = 'g_id';
    protected $table = 'fcm_group';

    protected $fillable = ["name"];


}
