<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->char('currency', 3)->default('IDR');
            $t->enum('default_cycle_type', ['weekly', 'monthly'])->default('weekly');
        });
        Schema::create('budget_cycles', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->enum('cycle_type', ['weekly', 'monthly']);
            $t->date('start_date');
            $t->date('end_date');
            $t->char('currency', 3);
            foreach (['incoming_amount', 'savings_allocation', 'fixed_bills_allocation'] as $field) {
                $t->decimal($field, 15, 2)->default(0);
            }
            $t->timestamp('closed_at')->nullable();
            $t->timestamps();
            $t->index(['user_id', 'closed_at', 'end_date']);
            $t->index(['user_id', 'start_date']);
            $t->unique(['id', 'user_id']);
        });
        Schema::create('expenses', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('budget_cycle_id');
            $t->unsignedBigInteger('user_id');
            $t->foreign(['budget_cycle_id', 'user_id'])->references(['id', 'user_id'])->on('budget_cycles')->cascadeOnDelete();
            $t->decimal('amount', 15, 2);
            $t->string('category', 60);
            $t->string('note', 500)->nullable();
            $t->date('spent_on');
            $t->timestamps();
            $t->index(['budget_cycle_id', 'spent_on']);
            $t->index(['budget_cycle_id', 'category']);
            $t->index(['user_id', 'spent_on']);
        });
        Schema::create('tasks', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('title', 150);
            $t->string('course', 100);
            $t->enum('priority', ['low', 'medium', 'high']);
            $t->decimal('estimated_hours', 6, 2);
            $t->dateTime('due_at');
            $t->enum('status', ['todo', 'in_progress', 'done'])->default('todo');
            $t->timestamps();
            $t->index(['user_id', 'status', 'due_at']);
            $t->index(['user_id', 'due_at']);
        });
    }

    public function down(): void
    {
        foreach (['tasks', 'expenses', 'budget_cycles'] as $table) {
            Schema::dropIfExists($table);
        }
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn(['default_cycle_type', 'currency']));
    }
};
