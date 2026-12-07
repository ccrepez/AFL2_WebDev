<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Favorite extends Model
{
    protected $fillable = ['product_id', 'name', 'note', 'image', 'tone', 'badge', 'sort_order'];

    public static function defaults(): array
    {
        return [
            ['slug' => 'soya-milk', 'name' => 'Soya Milk Original', 'note' => 'Gurih, lembut, rasa kedelai asli', 'image' => 'images/catalog/soya-original.jpg', 'tone' => 'cream', 'badge' => 'Terlaris'],
            ['slug' => 'soya-milk', 'name' => 'Soya Milk Strawberry', 'note' => 'Manis segar dengan aroma stroberi', 'image' => 'images/catalog/soya-strawberry.jpg', 'tone' => 'pink', 'badge' => 'Favorit'],
            ['slug' => 'aluna', 'name' => 'Aluna', 'note' => 'Sari kacang hijau dan almond', 'image' => 'images/catalog/aluna.jpg', 'tone' => 'olive', 'badge' => 'Bergizi'],
            ['slug' => 'jemi', 'name' => 'Jemi Jelly Milk', 'note' => 'Susu segar dengan jelly lembut', 'image' => 'images/catalog/jemi.jpg', 'tone' => 'sky', 'badge' => 'Isi jelly'],
        ];
    }

    public static function seedDefaults(): void
    {
        foreach (self::defaults() as $order => $card) {
            $product = Product::where('slug', $card['slug'])->first();

            if ($product) {
                $product->favorites()->create([
                    'name' => $card['name'],
                    'note' => $card['note'],
                    'image' => $card['image'],
                    'tone' => $card['tone'],
                    'badge' => $card['badge'],
                    'sort_order' => $order + 1,
                ]);
            }
        }
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
