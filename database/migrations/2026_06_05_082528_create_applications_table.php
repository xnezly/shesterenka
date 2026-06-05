<?php

use App\Models\Order;
use App\Models\Payment;
use App\Models\Status;
use App\Models\User;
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
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->date('date');
            $table->string('review')->default('Отзыва нет');
            $table->foreignIdFor(User::class)->constrained();
            $table->foreignIdFor(Payment::class)->constrained();
            $table->foreignIdFor(Status::class)->constrained();
            $table->foreignIdFor(Order::class)->constrained();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
