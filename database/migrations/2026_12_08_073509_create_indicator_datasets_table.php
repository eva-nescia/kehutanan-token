<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('indicator_datasets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('indicator_id')->constrained()->cascadeOnDelete();
            $table->string('tab_label')->default('Per Provinsi'); // e.g. "Per Provinsi", "Per Tipologi", "Per Negara Tujuan"
            $table->unsignedSmallInteger('year');
            $table->string('caption')->nullable();
            $table->json('columns'); // defines flat OR multi-level grouped headers, formulas, bars, and totals
            $table->json('rows');    // arbitrary key-value rows matching the column keys
            $table->timestamps();

            $table->unique(['indicator_id', 'tab_label', 'year']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('indicator_datasets');
    }
};