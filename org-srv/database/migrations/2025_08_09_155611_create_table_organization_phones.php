<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('organization_phones', function (Blueprint $table) {
            $table->id();
            $table->foreignId("organization_id")
                ->constrained("organizations")
                ->cascadeOnDelete();
            $table->string('phone_e164', 20);
            $table->boolean('is_primary')->default(false);
            $table->unique(['organization_id','phone_e164']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('organization_phones');
    }
};
