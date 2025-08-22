<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHeroSectionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
     Schema::create('hero_sections', function (Blueprint $table) {
    $table->id();
    $table->string('subtitle');
    $table->string('title');
    $table->text('description');
    $table->string('image')->nullable();
    $table->string('button_1_text')->nullable();
    $table->string('button_1_link')->nullable();
    $table->string('button_2_text')->nullable();
    $table->string('button_2_link')->nullable();
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('hero_sections');
    }
}
