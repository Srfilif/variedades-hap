<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('whatsapp_messages', function (Blueprint $table) {
            $table->id();
            $table->string('message_id')->unique();
            $table->string('from');
            $table->boolean('from_me')->default(false);
            $table->string('type'); // text, image, video, audio, document
            $table->text('body')->nullable();
            $table->json('media')->nullable(); // {buffer, mimetype, filename}
            $table->bigInteger('timestamp');
            $table->timestamps();

            $table->index('from');
            $table->index('timestamp');
        });

        Schema::create('whatsapp_chats', function (Blueprint $table) {
            $table->id();
            $table->string('chat_id')->unique();
            $table->string('name');
            $table->boolean('is_group')->default(false);
            $table->text('profile_picture')->nullable();
            $table->text('last_message')->nullable();
            $table->bigInteger('last_message_timestamp')->nullable();
            $table->integer('unread_count')->default(0);
            $table->json('participants')->nullable();
            $table->timestamps();

            $table->index('last_message_timestamp');
        });
    }

    public function down()
    {
        Schema::dropIfExists('whatsapp_messages');
        Schema::dropIfExists('whatsapp_chats');
    }
};