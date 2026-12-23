<?php

use Illuminate\\Database\\Migrations\\Migration;
use Illuminate\\Database\\Schema\\Blueprint;
use Illuminate\\Support\\Facades\\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('google_id')->nullable()->unique();
            $table->string('avatar')->nullable();
            $table->string('role')->default('user')->index();
            $table->string('status')->default('active')->index();
            $table->decimal('wallet_balance', 12, 2)->default(0);
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('api_keys', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name')->default('Default key');
            $table->string('key_prefix', 24)->index();
            $table->string('key_hash', 64)->unique();
            $table->unsignedInteger('daily_limit')->default(0);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamp('last_used_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });

        Schema::create('plans', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('billing_type')->default('subscription');
            $table->decimal('price', 12, 2)->default(0);
            $table->unsignedInteger('duration_days')->nullable();
            $table->unsignedBigInteger('request_limit')->default(0);
            $table->boolean('is_active')->default(true)->index();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('plan_id')->constrained()->restrictOnDelete();
            $table->string('status')->default('pending')->index();
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable()->index();
            $table->unsignedBigInteger('requests_limit')->default(0);
            $table->unsignedBigInteger('requests_used')->default(0);
            $table->timestamps();
        });

        Schema::create('api_usage_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('api_key_id')->nullable()->constrained()->nullOnDelete();
            $table->string('endpoint', 191);
            $table->string('method', 10)->default('GET');
            $table->unsignedSmallInteger('status_code')->nullable();
            $table->boolean('success')->default(false)->index();
            $table->unsignedInteger('response_time_ms')->nullable();
            $table->json('request_meta')->nullable();
            $table->string('error_message', 500)->nullable();
            $table->timestamps();
            $table->index(['user_id', 'created_at']);
        });

        Schema::create('wallet_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('type', 24);
            $table->decimal('amount', 12, 2);
            $table->decimal('balance_after', 12, 2);
            $table->string('status', 24)->default('pending')->index();
            $table->string('reference')->nullable()->unique();
            $table->string('gateway')->nullable();
            $table->json('meta')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'created_at']);
        });

        Schema::create('token_sources', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('source_key')->unique();
            $table->unsignedInteger('capacity')->default(28);
            $table->unsignedInteger('used')->default(0);
            $table->boolean('is_active')->default(true)->index();
            $table->string('health_status')->default('unknown');
            $table->timestamp('last_checked_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('token_sources');
        Schema::dropIfExists('wallet_transactions');
        Schema::dropIfExists('api_usage_logs');
        Schema::dropIfExists('subscriptions');
        Schema::dropIfExists('plans');
        Schema::dropIfExists('api_keys');
        Schema::dropIfExists('users');
    }
};
