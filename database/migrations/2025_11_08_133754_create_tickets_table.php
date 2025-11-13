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
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            // Relação com empresa
            $table->foreignId('branch_id')->constrained('branches')->onDelete('cascade');
            // Relação com categoria
            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');
            // Relação com usuário (solicitante)
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            // Relação com técnico (pode ser nulo inicialmente)
            $table->foreignId('technician_id')->nullable()->constrained('users')->onDelete('set null');
            $table->string('title');
            $table->text('description')->nullable();
            $table->enum('status', ['open', 'in_progress', 'resolved', 'closed', 'cancel'])->default('open');
            $table->enum('priority', ['low', 'medium', 'high'])->default('low');
            // Quem transferiu o ticket
            $table->foreignId('transferred_by')->nullable()->constrained('users')->onDelete('set null');
            //  Quando o ticket foi fechado
            $table->timestamp('closed_at')->nullable();
            //  Quem cancelou o ticket
            $table->foreignId('canceled_by')->nullable()->constrained('users')->onDelete('set null');
            //  Quando o ticket foi cancelado
            $table->timestamp('canceled_at')->nullable();
            //  Quando o ticket foi resolvido
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
