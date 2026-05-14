<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class subcategory extends Model
{
public function category(){
    return $this->belongsTo(category::class,'cat_id');
}   

}
