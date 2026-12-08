<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('indicator_values', function (Blueprint $table) {
            $table->string('dimension')->default('provinsi')->after('indicator_id');
        });
    }

    public function down(): void
    {
        Schema::table('indicator_values', function (Blueprint $table) {
            $table->dropColumn('dimension');
        });
    }
};