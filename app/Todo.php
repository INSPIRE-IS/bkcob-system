<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Todo extends Model
{
    use SoftDeletes;
    protected $primaryKey = 'todo_id';
    protected $table = 'todo';

    protected $fillable = ["todo_id", "todo", "todo_dt", "user_id_fk"];
}
