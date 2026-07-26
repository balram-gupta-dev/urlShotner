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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('company_name')->nullable();
            $table->string('email')->unique();
            $table->integer('role')->default(0)
                ->comment('0: Member, 1: Admin, 2: SuperAdmin');
            $table->string('password');
            $table->timestamps();
        });

        Schema::create('invitations', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('email');
            $table->string('token')->index();
            $table->integer('role')->default(0)
            ->comment('0: Member, 1: Admin');
            $table->string('company')->default(0);
            $table->integer('invited_by_user_id')->default(0);

            
            $table->timestamp('created_at')->nullable();
        });
        Schema::create('company', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('company_name');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('urls', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable();
            $table->string('original_url');
            $table->string('short_url');
            $table->integer('clicks')->default(0);
            $table->text('url_id')->default(0);
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
