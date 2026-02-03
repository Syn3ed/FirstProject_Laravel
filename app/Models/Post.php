<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Http\Request;
use PDO;
/*
* @property int id
* @property string title
* @property string content
* @property DateTime delete_at
* @property DateTime created_at
* @property DateTime updated_at
*/

class Post extends Model
{
    
    use SoftDeletes;

    protected $guarded = [];
    
}
