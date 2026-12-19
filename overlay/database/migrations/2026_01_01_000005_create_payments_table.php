<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('payments', function (Blueprint $t) {
            $t->id();
            $t->foreignId('rental_id')->unique()->constrained()->cascadeOnDelete();
            $t->enum('method', ['card_demo', 'transfer', 'on_pickup']);
            $t->decimal('amount', 10, 2);
            $t->enum('status', ['pending', 'paid'])->default('pending');
            $t->string('reference', 20);
            $t->string('card_last4', 4)->nullable(); // seuls les 4 derniers chiffres sont conservés
            $t->timestamp('paid_at')->nullable();
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('payments'); }
};
