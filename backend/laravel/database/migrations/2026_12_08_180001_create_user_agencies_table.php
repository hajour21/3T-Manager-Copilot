<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'application';

    public function up(): void
    {
        Schema::connection($this->connection)->create('user_agencies', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedBigInteger('agency_id');
            $table->timestamps();
            $table->unique(['user_id', 'agency_id']);
        });
    }

    public function down(): void
    {
        Schema::connection($this->connection)->dropIfExists('user_agencies');
    }
};
