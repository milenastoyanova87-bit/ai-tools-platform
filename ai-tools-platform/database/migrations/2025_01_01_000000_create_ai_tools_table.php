<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('ai_tools', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->text('description');
            $table->string('official_url');
            $table->enum('difficulty_level', ['beginner','intermediate','advanced']);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('ai_tools');
    }
};
