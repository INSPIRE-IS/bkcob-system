<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Member extends Model
{
    use SoftDeletes;
    protected $primaryKey = 'mem_id';
    protected $table = 'members';

    protected $fillable = ["bid", "mem_code", "role_id", "title", "initial_name", "surname", "password", 
	"salt", "position", "email", "telephone", "cell", "oneId", "active", "fireToken"];
    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'salt',
    ];

    public function business(){
        return $this->hasOne('App\Business', 'bid');
    }

    public function groupMember(){
        return $this->hasOne('App\GroupMember', 'mem_id');
    }
}
