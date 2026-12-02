<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('inquiries', function (Blueprint $table) {
            $table->string('confirmation_channel', 30)->nullable()->after('status');
            $table->timestamp('confirmed_at')->nullable()->after('confirmation_channel');
        });
    }

    public function down(): void
    {
        Schema::table('inquiries', function (Blueprint $table) {
            $table->dropColumn(['confirmation_channel', 'confirmed_at']);
        });
    }
};
