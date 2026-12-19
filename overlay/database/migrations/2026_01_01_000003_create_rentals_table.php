<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('rentals', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->foreignId('equipment_id')->constrained('equipment')->cascadeOnDelete();
            $t->date('start_date');
            $t->date('end_date');
            $t->unsignedInteger('quantity')->default(1);
            $t->decimal('total_price', 10, 2);
            $t->enum('status', ['pending','confirmed','returned','cancelled'])->default('pending');
            $t->timestamps();
            $t->index(['equipment_id','start_date','end_date']);
        });
    }
    public function down(): void { Schema::dropIfExists('rentals'); }
};
