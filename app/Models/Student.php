<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $primaryKey = 'studentid';
    protected $fillable = ['studentname','class','email','school']; 
    public $timestamps = false;
}
