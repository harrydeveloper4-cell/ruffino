<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inquiry extends Model
{
    protected $fillable = ['f_name', 'l_name', 'email', 'phone', 'message'];
}
