<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProMemberReg extends Model
{
    use HasFactory;
    public $fillable = ['name','email','profession','mobile','state','city','address','pincode','gender','birthdate','same_address'];
}
