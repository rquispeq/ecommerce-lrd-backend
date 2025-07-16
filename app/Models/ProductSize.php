<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Size;

class ProductSize extends Model
{
    public function size(){
        return $this->belongsTo(Size::class);
    }
}
