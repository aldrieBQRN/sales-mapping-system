<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('client_types', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->string('color_code')->default('#000000');
            $table->timestamps();
        });
    }
    public function down()
    {
        Schema::dropIfExists('client_types');
    }
};
