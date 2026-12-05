<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Industry extends Model
{
    use SoftDeletes;
    protected $primaryKey = 'ind_id';
    protected $table = 'industry';

    protected $fillable = ["name",];
}
