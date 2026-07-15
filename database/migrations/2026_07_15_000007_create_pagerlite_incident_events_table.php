<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pagerlite_incident_events', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->foreignUlid('incident_id')->constrained('pagerlite_incidents');
            $table->foreignUlid('member_id')->nullable()->constrained('pagerlite_members');
            $table->string('actor_id')->nullable();
            $table->string('type');
            $table->json('meta')->nullable();
            $table->timestamps();

            $table->index(['incident_id', 'created_at']);
        });
    }
};
