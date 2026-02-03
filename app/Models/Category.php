<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;


/*
* @property int id
* @property string name
* @property DateTime delete_at
* @property DateTime created_at
* @property DateTime updated_at
*/


class Category extends Model
{
   use SoftDeletes;

    public function products(){
        return  $this->hasMany(Product::class,'category_id','id');
    }

}
