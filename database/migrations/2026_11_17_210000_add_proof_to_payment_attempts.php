<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('payment_attempts', function (Blueprint $table) {
            $table->string('proof_path')->nullable();
            $table->string('verification_note', 1000)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('payment_attempts', function (Blueprint $table) {
            $table->dropColumn(['proof_path', 'verification_note']);
        });
    }
};
