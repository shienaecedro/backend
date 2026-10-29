<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CarouselItems extends Model
{
    protected $table = 'carousel_items'; /*Table associated with the model*/
    protected $primaryKey = 'carousel_item_id'; /*Primary key associated with the table*/
    protected $fillable = ['carousel_item_title', 'image_path', 'description', 'user_id']; /*Mass assignable attributes*/ 
}
