<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// H1 (kendi fikrim): Her gezi yazısına "Gezi Bilgi Kartı" alanları eklenir.
return new class extends Migration
{
    public function up()
    {
        Schema::table('blogs', function (Blueprint $table) {
            $table->string('destination', 150)->nullable()->after('title');   // Şehir / ülke
            $table->string('best_season', 100)->nullable()->after('destination'); // En iyi gidiş zamanı
            $table->string('budget', 100)->nullable()->after('best_season');   // Tahmini bütçe
        });
    }

    public function down()
    {
        Schema::table('blogs', function (Blueprint $table) {
            $table->dropColumn(['destination', 'best_season', 'budget']);
        });
    }
};
