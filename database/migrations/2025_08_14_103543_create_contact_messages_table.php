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
        Schema::create('contact_messages', function (Illuminate\Database\Schema\Blueprint $table) {
            $table->id();
            $table->string('name', 35);
            $table->string('email', 191);
            $table->string('phone', 35);
            $table->boolean('with_file')->default(false);
            $table->string('file_path')->nullable();
            $table->string('file_original_name')->nullable();
            $table->text('message')->nullable();
            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contact_messages');
    }
};
