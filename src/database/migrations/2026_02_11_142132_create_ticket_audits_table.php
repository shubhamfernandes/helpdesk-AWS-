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
        Schema::create('ticket_audits', function (Blueprint $table) {
            $table->id();

            $table->foreignId('ticket_id')->constrained()->cascadeOnDelete();

            // who did it (nullable for system actions later)
            $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();

            // e.g. created, workflow_updated, content_updated
            $table->string('type', 60);

            // store before/after in a structured way
            $table->json('changes')->nullable();

            // optional useful metadata
            $table->string('ip', 45)->nullable();
            $table->text('user_agent')->nullable();

            $table->timestamps();

            $table->index(['ticket_id', 'created_at']);
            $table->index(['actor_id', 'created_at']);
            $table->index(['type', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ticket_audits');
    }
};
