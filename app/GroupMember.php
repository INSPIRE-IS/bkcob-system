<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GroupMember extends Model
{
    use SoftDeletes;
    protected $primaryKey = 'gm_id';
    protected $table = 'group_member';

    protected $fillable = ["g_id", "mem_id"];

    public function fcmGroup(){
        return $this->belongsTo('App\FcmGroup');
    }
}
