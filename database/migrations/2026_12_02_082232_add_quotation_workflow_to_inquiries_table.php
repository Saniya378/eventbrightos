<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('inquiries', function (Blueprint $table) {
            $table->string('assigned_to', 120)->nullable()->after('status');
            $table->string('quoted_amount', 80)->nullable()->after('assigned_to');
            $table->text('admin_notes')->nullable()->after('quoted_amount');
        });

        DB::table('inquiries')->where('status', 'new')->update(['status' => 'pending']);
    }

    public function down(): void
    {
        Schema::table('inquiries', function (Blueprint $table) {
            $table->dropColumn(['assigned_to', 'quoted_amount', 'admin_notes']);
        });
    }
};
