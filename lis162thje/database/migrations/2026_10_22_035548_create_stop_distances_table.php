
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stop_distances', function (Blueprint $table) {
            $table->id();

            $table->foreignId('stop_id')
                ->constrained()
                ->restrictOnDelete();

            $table->foreignId('building_id')
                ->constrained()
                ->restrictOnDelete();

            $table->decimal('walking_distance_m', 10, 2);
            $table->unsignedInteger('walking_time_minutes')->nullable();

            $table->timestamps();

            $table->unique(['stop_id', 'building_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stop_distances');
    }
};
