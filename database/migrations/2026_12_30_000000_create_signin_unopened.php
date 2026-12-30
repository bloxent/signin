<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Accounts somebody's program made over the application API, until the first person comes in. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('signin_unopened', function (Blueprint $table): void {
            $table->unsignedInteger('user_id')->primary();
            $table->char('password_print', 64);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('signin_unopened');
    }
};
