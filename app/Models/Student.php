<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;
    //$guarded = [];
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'age',
        // add other fields you want to allow for mass assignment
    ];
}
