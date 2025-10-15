<?php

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
        Schema::table('iurans', function (Blueprint $table) {
            $table->string('uid')->after('id')->nullable();
            $table->decimal('jumlah', 15, 2);
            $table->string('bukti_pembayaran')->nullable(); // path file PDF
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('iurans', function (Blueprint $table) {
            $table->dropColumn('uid');
            $table->dropColumn('jumlah');
            $table->dropColumn('bukti_pembayaran');
        });
    }
};
