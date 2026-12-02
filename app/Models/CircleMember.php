<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CircleMember extends Model
{
    protected $table = 'circle_members';
    protected $fillable = ['full_name', 'role', 'place_name', 'reach', 'active', 'pastoral_note'];
    protected $casts = ['active' => 'boolean'];
}
