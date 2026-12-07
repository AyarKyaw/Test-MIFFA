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
        Schema::create('exam_questions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('exam_id')
                ->constrained('exams')
                ->cascadeOnDelete();

            $table->text('question');

            $table->enum('type', [
                'fill_blank',
                'multiple_choice',
                'text_answer',
                'true_false',
            ]);

            $table->json('options')->nullable();

            $table->text('correct_answer')->nullable();

            $table->decimal('marks', 8, 2)->default(1);

            $table->unsignedInteger('order')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exam_questions');
    }

};
