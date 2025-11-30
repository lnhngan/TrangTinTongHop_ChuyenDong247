<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('baiviet', function (Blueprint $table) {
            $table->id();
            $table->string('tieude');
            $table->string('slug')->unique();
            $table->text('tomtat');
            $table->longText('noidung');
            $table->string('hinhanh')->nullable();
            $table->boolean('trangthai')->default(true);
            $table->unsignedBigInteger('danhmuc_id');
            $table->unsignedBigInteger('user_id');
            $table->integer('luotxem')->default(0);
            $table->timestamps();

            $table->foreign('danhmuc_id')->references('id')->on('danhmuc')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('baiviet');
    }
};