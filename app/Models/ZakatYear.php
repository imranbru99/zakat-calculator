<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ZakatYear extends Model
{
    protected $table = 'zakat_years';

    protected $fillable = ['hawl_label', 'due_on', 'wealth', 'nisab_used', 'zakat_due', 'paid', 'madhhab', 'working'];

    protected $casts = ['due_on' => 'date', 'wealth' => 'decimal:2', 'nisab_used' => 'decimal:2', 'zakat_due' => 'decimal:2', 'paid' => 'boolean'];
}
