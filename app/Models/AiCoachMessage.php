<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AiCoachMessage extends Model
{
    protected $fillable = ['member_id', 'role', 'content'];
}
