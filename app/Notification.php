<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Notification extends Model
{
    use SoftDeletes;
    protected $primaryKey = 'note_id';
    //protected $table = 'notifications';

    protected $fillable = ["note_id", "title", "sub_title", "n_date", "n_time", "message", "iconName", "iconImage", "addName", "addImage", "url_link", "send_rsvp", "g_id", "created_at", "created_by"];
}
