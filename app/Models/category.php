<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class category extends Model
{
   protected $fillable = [
    'name',
    'id',
    'address',
    'city',
   ];

   public function catergory(){
    return $this->belongsToMany(category::class);
   }
}
