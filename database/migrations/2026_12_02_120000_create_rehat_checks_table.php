<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rehat_checks', function (Blueprint $table) {
            $table->id();
            $table->string('practice_name');
            $table->date('checked_on')->nullable();
            $table->boolean('kept')->default(false);
            $table->unsignedInteger('streak')->default(0);
            $table->boolean('missed')->default(false);
            $table->string('limb');
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rehat_checks');
    }
};
