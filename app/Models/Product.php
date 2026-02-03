<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/*
* @property int id
* @property string url_image
* @property string title
* @property float price
* @property int category_id
* @property float price
* @property DateTime delete_at
* @property DateTime created_at
* @property DateTime updated_at
*/


class Product extends Model
{
    use SoftDeletes;

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id','id');
    }
}
