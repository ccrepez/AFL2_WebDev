<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Poster menu tidak lagi ditampilkan di galeri.
     */
    public function up(): void
    {
        DB::table('galleries')->where('category', 'poster')->delete();
    }

    public function down(): void
    {
        //
    }
};
