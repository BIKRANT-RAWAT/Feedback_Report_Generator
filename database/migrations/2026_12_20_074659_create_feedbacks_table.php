
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('feedbacks', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('program_id')
                ->constrained('programs')
                ->cascadeOnDelete();

            $table->unsignedTinyInteger('rating');
            $table->text('feedback');

            $table->timestamps();

            $table->unique(
                ['user_id', 'program_id'],
                'unique_user_program_feedback'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('feedbacks');
    }
};
