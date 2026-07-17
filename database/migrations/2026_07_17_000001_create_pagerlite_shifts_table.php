<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pagerlite_shifts', function (Blueprint $table): void {
            $table->ulid('id')->primary();
            $table->foreignUlid('member_id')->constrained('pagerlite_members');
            $table->dateTime('starts_at');
            $table->dateTime('ends_at');
            $table->timestamps();

            $table->index(['starts_at', 'ends_at']);
        });
    }
};
