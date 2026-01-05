<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('spd_pengajuan_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('spd_id')->constrained('spds')->cascadeOnDelete();
            $table->string('kode_item');
            $table->unsignedBigInteger('amount')->default(0);
            $table->timestamps();

            $table->unique(['spd_id', 'kode_item']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('spd_pengajuan_items');
    }
};
