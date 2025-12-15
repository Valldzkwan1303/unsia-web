<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('taping_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('mata_kuliah');
            $table->date('tanggal');
            $table->string('sesi');
            $table->text('keterangan')->nullable();
            $table->enum('status', ['Pending', 'Approved', 'Rejected', 'Taping', 'Editing', 'Ready', 'Published'])->default('Pending');
            $table->string('semester')->nullable();
            $table->string('tahun_akademik')->nullable();
            $table->string('judul_video')->nullable();
            $table->string('link_video')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('taping_requests');
    }
};
