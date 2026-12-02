<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('inquiries', function (Blueprint $table) {
            $table->string('email', 150)->nullable()->change();
            $table->string('preferred_contact_method', 40)->nullable()->after('email');
            $table->string('event_time', 60)->nullable()->after('event_date');
            $table->unsignedInteger('expected_guests')->nullable()->after('event_location');
            $table->json('services_required')->nullable()->after('expected_guests');
            $table->string('reference_photo_path', 255)->nullable()->after('message');
        });
    }

    public function down(): void
    {
        Schema::table('inquiries', function (Blueprint $table) {
            $table->dropColumn([
                'preferred_contact_method',
                'event_time',
                'expected_guests',
                'services_required',
                'reference_photo_path',
            ]);
        });
    }
};
