<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assets', function (Blueprint $table) {
            $table->id();
            $table->string('asset_code')->unique();      // otomatis tergenerate, ex: AST-0001
            $table->string('serial_number')->nullable()->unique();
            $table->string('nama');
            $table->string('brand')->nullable();
            $table->string('tipe')->nullable();
            $table->text('spek')->nullable();

            $table->enum('status', ['Good Condition', 'Need Upgrade', 'Break Down'])
                ->default('Good Condition');

            $table->string('qr_code_token')->unique();    // token unik untuk URL QR, auto-generate UUID
            $table->string('dokumen')->nullable();         // path file dokumen BA Serah Terima (pdf/gambar)

            // opsional: siapa yang sedang memegang aset ini
            $table->foreignId('employee_id')->nullable()->constrained('employees')->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assets');
    }
};
