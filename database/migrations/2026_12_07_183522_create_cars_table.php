
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cars', function (Blueprint $table) {
            $table->id();

            $table->string('brand', 100);
            $table->string('model', 100);
            $table->unsignedSmallInteger('year');
            $table->string('plate', 10)->unique();
            $table->string('color', 50)->nullable();

            $table->unsignedInteger('mileage')->default(0);

            $table->decimal('daily_rate', 10, 2);

            $table->text('description')->nullable();
            $table->string('photo')->nullable();

            $table->string('status', 20)->default('available');

            $table->timestamps();

            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cars');
    }
};
