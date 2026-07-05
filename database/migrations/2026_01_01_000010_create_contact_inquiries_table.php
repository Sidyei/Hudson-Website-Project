<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contact_inquiries', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('email', 254)->index();
            $table->string('phone', 50)->nullable();
            $table->string('company', 200)->nullable();
            $table->string('subject', 100);
            $table->text('message');
            $table->string('ip_address', 45)->nullable(); // IPv6 max = 45 chars
            $table->string('user_agent', 500)->nullable();
            $table->timestamps();

            // Index for admin filtering
            $table->index(['created_at', 'subject']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_inquiries');
    }
};
