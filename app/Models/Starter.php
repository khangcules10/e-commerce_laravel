<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Starter extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = ['starter_title', 'starter_description', 'starter_img', 'status'];
}
