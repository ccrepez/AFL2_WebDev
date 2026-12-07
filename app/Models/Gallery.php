<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    protected $fillable = ['product_id', 'title', 'category', 'image'];

    /**
     * Foto bawaan ada di public/images, foto unggahan admin ada di storage.
     */
    protected function imageUrl(): Attribute
    {
        return Attribute::get(fn (): string => str_starts_with($this->image, 'images/')
            ? asset($this->image)
            : asset('storage/'.$this->image));
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
