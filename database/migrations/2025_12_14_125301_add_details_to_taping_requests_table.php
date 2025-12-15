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
        Schema::table('taping_requests', function (Blueprint $table) {
            $table->string('editor')->nullable();
            $table->integer('progress')->default(0);
            $table->integer('views')->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('taping_requests', function (Blueprint $table) {
            $table->dropColumn(['editor', 'progress', 'views']);
        });
    }
};
