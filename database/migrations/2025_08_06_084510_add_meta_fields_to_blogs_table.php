<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMetaFieldsToBlogsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
      Schema::table('blogs', function (Blueprint $table) {
        $table->text('meta_description')->nullable();
        $table->text('short_description')->nullable();
        $table->string('publisher')->nullable();
        $table->unsignedBigInteger('category_id')->nullable()->change(); // if not already nullable
        $table->unsignedBigInteger('views')->default(0);
        $table->boolean('is_live')->default(false);
    });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
       Schema::table('blogs', function (Blueprint $table) {
            $table->dropColumn([
                'meta_description',
                'short_description',
                'publisher',
                'views',
                'is_live',
            ]);

            // Optionally revert category_id to NOT NULL if it was previously not nullable
            // You must make sure it's safe before doing this (e.g., no nulls exist)
            // $table->unsignedBigInteger('category_id')->nullable(false)->change();
        });
    }

}
