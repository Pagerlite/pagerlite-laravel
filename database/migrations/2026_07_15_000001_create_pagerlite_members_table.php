<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pagerlite_members', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('slack_webhook_url')->nullable();
            $table->string('discord_webhook_url')->nullable();
            $table->unsignedInteger('position');
            $table->timestamps();

            $table->index('position');
        });
    }
};
