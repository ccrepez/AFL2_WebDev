<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    protected $fillable = ['product_id', 'title', 'category', 'image'];

    public function imageUrl()
    {
        // Foto bawaan ada di folder public/images, foto upload ada di storage
        if (str_starts_with($this->image, 'images/')) {
            return asset($this->image);
        }

        return asset('storage/'.$this->image);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
