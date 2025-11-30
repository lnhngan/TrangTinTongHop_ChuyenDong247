<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('quangcao', function (Blueprint $table) {
            $table->id();
            $table->string('tieude');
            $table->text('noidung');
            $table->string('hinhanh')->nullable();
            $table->string('lienket')->nullable();
            $table->boolean('trangthai')->default(true);
            $table->string('vitri');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('quangcao');
    }
};