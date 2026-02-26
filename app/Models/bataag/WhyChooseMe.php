<?php

namespace App\Models\bataag;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WhyChooseMe extends Model
{
    use HasFactory;
    protected $table = 'bataag_choose_me';
    protected $fillable = ['title', 'description', 'image_path', 'image_name'];
}
