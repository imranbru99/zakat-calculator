<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('zakat_years', function (Blueprint $table) {
            $table->id();
            $table->string('hawl_label');
            $table->date('due_on')->nullable();
            $table->decimal('wealth', 12, 2)->default(0);
            $table->decimal('nisab_used', 12, 2)->default(0);
            $table->decimal('zakat_due', 12, 2)->default(0);
            $table->boolean('paid')->default(false);
            $table->string('madhhab');
            $table->text('working')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('zakat_years');
    }
};
