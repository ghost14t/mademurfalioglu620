<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Ek özellik #22: Okuyucunun rota / konu önermesi.
return new class extends Migration
{
    public function up()
    {
        Schema::create('topic_suggestions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name', 100);
            $table->string('email', 255);
            $table->string('topic', 200);
            $table->text('message')->nullable();
            $table->string('status', 20)->default('bekliyor'); // bekliyor, kabul, ret
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('topic_suggestions');
    }
};
