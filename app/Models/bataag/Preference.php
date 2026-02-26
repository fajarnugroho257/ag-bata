<?php

namespace App\Models\bataag;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Preference extends Model
{
    use HasFactory;
    protected $table = 'table_bataag_preference';
    protected $fillable = ['pref_name', 'pref_value'];
}
