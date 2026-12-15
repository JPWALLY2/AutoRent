
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();

            $table->string('name', 150);

            $table->string('cpf', 14)->unique();

            $table->string('phone', 20);

            $table->string('email')->nullable();

            $table->string('driver_license', 30)->nullable();

            $table->string('zip_code', 10)->nullable();

            $table->string('address')->nullable();

            $table->string('number', 20)->nullable();

            $table->string('complement')->nullable();

            $table->string('neighborhood')->nullable();

            $table->string('city', 100)->nullable();

            $table->string('state', 2)->nullable();

            $table->timestamps();

            $table->index('name');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
