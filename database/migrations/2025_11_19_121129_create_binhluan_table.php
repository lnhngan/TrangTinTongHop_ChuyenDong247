<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('binhluan', function (Blueprint $table) {
            $table->id();
            $table->text('noidung');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('baiviet_id');
            $table->boolean('duyet')->default(false);
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('baiviet_id')->references('id')->on('baiviet')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('binhluan');
    }
};