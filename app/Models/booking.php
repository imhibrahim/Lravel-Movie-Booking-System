<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class booking extends Model
{


function  user(){

return $this->belongsTo(user::class,'user_id');

}
function  theater(){
    
return $this->belongsTo(theater::class,'theater_id');
}
function  movie(){
    
return $this->belongsTo(movie::class,'movie_id');
}

}
