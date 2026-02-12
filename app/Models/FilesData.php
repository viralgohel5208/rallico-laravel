<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FilesData extends Model{
    use HasFactory;
    protected $table = 'files_data';
    protected $fillable = [
       'name', 'email', 'mobile', 'city', 'message', 'myfile', 'created_at', 'updated_at'
    ];
}
