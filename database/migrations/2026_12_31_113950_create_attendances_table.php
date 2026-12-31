
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();

            $table->foreignId('student_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->foreignId('class_schedule_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->timestamp('check_in_at')->nullable();

            $table->enum('status', ['Present', 'Late', 'Absent'])
                  ->default('Absent');

            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();

            $table->decimal('accuracy', 10, 2)->nullable();
            $table->text('address')->nullable();

            $table->timestamps();

            $table->unique(['student_id', 'class_schedule_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
