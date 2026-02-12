<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MemoryWall extends Model{
   use HasFactory;
   protected $table = 'memory-wall';
   protected $fillable = [
      'sec_one_heading', 'sec_one_sub_heading', 'sec_one_video', 'sec_two_heading', 'sec_two_image', 'sec_three_heading', 'sec_three_sub_heading', 'sec_three_steps', 'sec_three_image', 'sec_four_heading', 'sec_four_sub_heading', 'sec_four_video', 'sec_four_image1', 'sec_four_image2', 'sec_five_heading', 'sec_five_after_image', 'sec_five_before_image', 'sec_six_heading', 'sec_six_video', 'sec_seven_heading', 'sec_seven_video', 'sec_seven_description', 'created_at', 'updated_at'
   ];
}
