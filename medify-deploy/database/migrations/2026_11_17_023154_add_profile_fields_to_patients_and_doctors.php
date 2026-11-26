<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('patients', function (Blueprint $table) {
            $table->string('photo_path')->nullable()->after('address');
            $table->date('birth_date')->nullable()->after('photo_path');
            $table->string('sex', 10)->nullable()->after('birth_date');
        });

        Schema::table('doctors', function (Blueprint $table) {
            $table->string('phone', 30)->nullable()->after('specialization');
            $table->text('bio')->nullable()->after('photo_path');
        });
    }

    public function down(): void
    {
        Schema::table('patients', function (Blueprint $table) {
            $table->dropColumn(['photo_path', 'birth_date', 'sex']);
        });

        Schema::table('doctors', function (Blueprint $table) {
            $table->dropColumn(['phone', 'bio']);
        });
    }
};