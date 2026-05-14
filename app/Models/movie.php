<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class movie extends Model
{
    
public function category(){
    return $this->belongsTo(category::class,'cat_id');
}  

public function subcategory(){
    return $this->belongsTo(subcategory::class,'subcat_id');
}  



}
