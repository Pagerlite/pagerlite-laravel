<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pagerlite_incidents', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->string('title');
            $table->text('message')->nullable();
            $table->string('service')->nullable();
            $table->string('status')->default('open');
            $table->unsignedTinyInteger('escalation_level')->default(0);
            $table->string('acknowledged_by_id')->nullable();
            $table->timestamp('acknowledged_at')->nullable();
            $table->timestamps();

            $table->index('status');
            $table->index('created_at');
        });
    }
};
