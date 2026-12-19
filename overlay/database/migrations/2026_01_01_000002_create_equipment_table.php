<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('equipment', function (Blueprint $t) {
            $t->id();
            $t->foreignId('category_id')->constrained()->cascadeOnDelete();
            $t->string('name');
            $t->text('description')->nullable();
            $t->string('image')->nullable();
            $t->decimal('price_per_day', 8, 2);
            $t->unsignedInteger('stock')->default(1);
            $t->boolean('is_popular')->default(false);
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('equipment'); }
};
