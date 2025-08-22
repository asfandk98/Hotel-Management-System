<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateChatMessagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
         Schema::create('chat_messages', function (Blueprint $table) {
            $table->id();
            $table->string('session_id'); // To group messages by user session
            $table->enum('sender', ['user', 'bot']);
            $table->text('message');
            $table->json('metadata')->nullable(); // To store extracted intents/entities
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
        Schema::dropIfExists('chat_messages');
    }
}
