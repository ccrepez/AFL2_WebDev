<?php

namespace Tests\Feature;

use App\Models\Gallery;
use App\Models\Product;
use App\Models\ProductFlavor;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ModuleFeaturesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    private function admin(): User
    {
        return User::where('email', 'admin@divija.com')->firstOrFail();
    }

    public function test_guest_is_redirected_from_admin_pages(): void
    {
        $this->get('/admin/rasa')->assertRedirect(route('login'));
        $this->get('/admin/galeri')->assertRedirect(route('login'));
    }

    public function test_admin_can_create_update_and_delete_a_flavor(): void
    {
        $product = Product::firstOrFail();
        $this->actingAs($this->admin());

        $this->post('/admin/rasa', [])->assertSessionHasErrors(['product_id', 'name']);

        $this->post('/admin/rasa', ['product_id' => $product->id, 'name' => 'Pandan']);
        $flavor = ProductFlavor::where('name', 'Pandan')->firstOrFail();

        $this->post('/admin/rasa', ['product_id' => $product->id, 'name' => 'Pandan'])->assertSessionHasErrors('name');
        $this->post('/admin/rasa', ['product_id' => 999, 'name' => 'Matcha'])->assertSessionHasErrors('product_id');

        $this->put("/admin/rasa/{$flavor->id}", ['product_id' => $product->id, 'name' => 'Taro']);
        $this->assertDatabaseHas('product_flavors', ['id' => $flavor->id, 'name' => 'Taro']);

        $this->delete("/admin/rasa/{$flavor->id}");
        $this->assertModelMissing($flavor);
    }

    public function test_product_page_is_bound_by_slug(): void
    {
        $this->get('/produk/soya-milk')->assertOk()->assertSee('Soya Milk');
        $this->get('/produk/tidak-ada')->assertNotFound();
    }

    public function test_home_shows_favorite_cards(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSeeInOrder(['Soya Milk Original', 'Soya Milk Strawberry', 'Aluna', 'Jemi Jelly Milk']);
    }

    public function test_gallery_can_be_searched_and_paginated(): void
    {
        $this->get('/galeri')->assertViewHas('galleries', fn ($galleries) => $galleries->count() === 6 && $galleries->hasPages());

        $this->get('/galeri?search=jemi')->assertViewHas('galleries', fn ($galleries) => $galleries->total() === 2);
    }

    public function test_admin_can_add_replace_and_delete_a_gallery_photo(): void
    {
        Storage::fake('public');
        $product = Product::firstOrFail();
        $this->actingAs($this->admin());

        $this->post('/admin/galeri', [])->assertSessionHasErrors(['product_id', 'title', 'image']);

        $this->post('/admin/galeri', ['product_id' => $product->id, 'title' => 'Foto baru', 'image' => UploadedFile::fake()->image('a.jpg')]);
        $photo = Gallery::where('title', 'Foto baru')->firstOrFail();
        $oldImage = $photo->image;
        Storage::disk('public')->assertExists($oldImage);
        $this->assertTrue($photo->product->is($product));

        $this->put("/admin/galeri/{$photo->id}", ['product_id' => $product->id, 'title' => 'Foto diganti', 'image' => UploadedFile::fake()->image('b.jpg')]);
        $photo->refresh();
        Storage::disk('public')->assertMissing($oldImage);
        Storage::disk('public')->assertExists($photo->image);

        $this->delete("/admin/galeri/{$photo->id}");
        Storage::disk('public')->assertMissing($photo->image);
        $this->assertModelMissing($photo);
    }
}
