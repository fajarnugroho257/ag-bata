<?php

namespace App\Models\bataag;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Aboutme extends Model
{
    use HasFactory;
    protected $table = 'bataag_about_me';
    protected $fillable = ['description'];
}
