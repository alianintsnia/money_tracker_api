<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->enum('type', ['income', 'expense']); // pemasukan atau pengeluaran
            $table->string('title');                      // nama transaksi
            $table->decimal('amount', 15, 2);            // nominal
            $table->string('category');                  // kategori (makan, transport, dll)
            $table->text('note')->nullable();             // catatan opsional
            $table->date('date');                         // tanggal transaksi
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};