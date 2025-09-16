<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
   public function up(): void
{
    Schema::table('forms', function (Blueprint $table) {
        $table->enum('status', ['pending', 'approved', 'declined'])
              ->default('pending')
              ->after('tanggal_kembali'); // letakkan setelah kolom tanggal_kembali biar rapi
    });
}

public function down(): void
{
    Schema::table('forms', function (Blueprint $table) {
        $table->dropColumn('status');
    });
}

};
