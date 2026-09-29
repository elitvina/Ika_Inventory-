<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSlidesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('slides', function (Blueprint $table) {
            $table->id(); // Menambahkan kolom id sebagai primary key
            $table->string('images'); // Menambahkan kolom images sebagai string
            $table->string('caption_title')->nullable(); // Menambahkan kolom caption_title sebagai string yang boleh kosong
            $table->text('caption_content')->nullable(); // Menambahkan kolom caption_content sebagai teks yang boleh kosong
            $table->timestamps(); // Menambahkan kolom created_at dan updated_at
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('slides'); // Menghapus tabel slides jika migrasi dibatalkan
    }
}
