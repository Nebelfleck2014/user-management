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
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'manager', 'agent'])->default('agent');
            $table->enum('status', ['active', 'inactive', 'banned'])->default('active');
            $table->string('position')->nullable();
            $table->string('phone');
            $table->string('city');
            $table->string('avatar')->nullable();
            $table->enum('gender', ['male', 'female'])->default('male');

            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'role',
                'status',
                'position',
                'phone',
                'city',
                'avatar',
                'gender',
            ]);
            $table->dropSoftDeletes();
        });
    }
};
