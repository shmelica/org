<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('buildings', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            $table->string("address");
            $table->decimal("latitude", 9, 6);
            $table->decimal("longitude", 9, 6);
            $table->index(["latitude", "longitude"]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('buildings');
    }
};
