<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MineTask extends Model
{
    protected $table = 'mine_tasks';

    protected $fillable = ['task', 'mood', 'stake', 'done', 'private_note'];

    protected $casts = ['done' => 'boolean'];
}
