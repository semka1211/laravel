<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->string('first_name')->after('id');      // имя
        $table->string('last_name')->after('first_name'); // фамилия
        $table->date('birth_date')->nullable()->after('last_name'); // дата рождения
        // Поле created_at уже есть по умолчанию в Laravel
    });
}

public function down(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn(['first_name', 'last_name', 'birth_date']);
    });
}
};
