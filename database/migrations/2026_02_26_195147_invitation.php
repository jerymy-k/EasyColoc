<?php
// database/migrations/xxxx_xx_xx_xxxxxx_create_colocation_invitations_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('invitations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('colocation_id')->constrained()->onDelete('cascade');
            $table->foreignId('invited_by')->constrained('users')->onDelete('cascade');
            $table->string('email')->index();
            $table->string('token', 64)->unique();
            $table->timestamp('invited_at');
            $table->timestamp('accepted_at')->nullable();
            $table->timestamps();
            
            $table->unique(['colocation_id', 'email']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('colocation_invitations');
    }
};