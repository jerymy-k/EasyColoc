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
        Schema::create('qui_doit_a_quis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('colocation_id')->constrained()->onDelete('cascade');
            $table->foreignId('doit_paye_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('a_user_id')->constrained('users')->onDelete('cascade');
            $table->float('montant');
            $table->enum('status', ['non paye', 'paye'])->default('non payé');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('qui_doit_a_quis');
    }
};
