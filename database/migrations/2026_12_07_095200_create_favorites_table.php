<?php

use App\Models\Favorite;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('favorites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('note');
            $table->string('image');
            $table->string('tone')->default('cream');
            $table->string('badge')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Favorite::seedDefaults();
    }

    public function down(): void
    {
        Schema::dropIfExists('favorites');
    }
};
