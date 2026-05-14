<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('movies', function (Blueprint $table) {
            $table->id();
            $table->string("title",200);
            $table->string("description",255);
            $table->bigInteger("duration");
            $table->date("release_date");
            $table->string("language");
            $table->string("image");
            $table->unsignedBigInteger("cat_id");
            $table->foreign("cat_id")->references('id')->on("categories")->onDelete('cascade');
            $table->unsignedBigInteger("subcat_id");
            $table->foreign("subcat_id")->references('id')->on("subcategories")->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movies');
    }
};
