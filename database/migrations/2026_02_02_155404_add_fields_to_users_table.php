<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('phone')->nullable();
            $table->string('postcode')->nullable();
            $table->string('transmission')->nullable();
            $table->string('subject')->nullable();
            $table->text('details')->nullable();
            // avatar path, default null
            $table->string('avatar')->nullable();
            // Approval status
            $table->boolean('is_approved')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'first_name',
                'last_name',
                'phone',
                'postcode',
                'transmission',
                'subject',
                'details',
                'avatar',
                'is_approved',
            ]);
        });
    }
};
