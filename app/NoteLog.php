<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class NoteLog extends Model
{
    use SoftDeletes;
    protected $primaryKey = 'nl_id';
    protected $table = 'note_logs';

    protected $fillable = ["nl_id", "mem_id", "result", "n_id"];
}
