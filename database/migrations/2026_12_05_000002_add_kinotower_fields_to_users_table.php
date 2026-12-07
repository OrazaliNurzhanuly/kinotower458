<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Дополняем стандартную таблицу users полями сервиса Kinotower.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->renameColumn('name', 'fio');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->date('birthday')->nullable()->after('fio');
            $table->foreignId('gender_id')->nullable()->after('birthday')
                ->constrained('genders')->nullOnDelete();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('gender_id');
            $table->dropColumn(['birthday', 'deleted_at']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->renameColumn('fio', 'name');
        });
    }
};
