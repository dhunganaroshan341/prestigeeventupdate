<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->string('father_name')->nullable();
            $table->string('email')->nullable();
            $table->integer('age')->nullable();
            $table->integer('father_age')->nullable();
            $table->integer('mother_age')->nullable();
            $table->string('mother_name')->nullable();
            $table->string(column: 'qualification')->nullable();
            $table->string('address')->nullable();
            $table->string('occupation_type')->nullable();
            $table->string('occupation_name')->nullable();
            $table->boolean('married_status')->default(false);
            $table->string('wife_name')->nullable();
            $table->string('wife_age')->nullable();
            $table->string('wife_qualification')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('leads', function (Blueprint $table) {
            $table->dropColumn(['father_name', 'mother_name', 'married_status', 'wife_name', 'age', 'email', 'father_age', 'mother_age', 'wife_qualification', 'wife_age', 'address', 'qualification']);
        });
    }
};
