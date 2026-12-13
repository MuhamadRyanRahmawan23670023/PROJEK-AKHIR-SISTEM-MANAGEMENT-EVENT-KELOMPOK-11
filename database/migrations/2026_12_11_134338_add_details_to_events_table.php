<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->time('end_time')->nullable()->after('event_time');
            $table->string('event_type')->default('Offline')->after('location');
            $table->string('organizer')->nullable()->after('event_type');
            $table->integer('vip_price')->nullable()->after('quota');
            $table->integer('vip_quota')->nullable()->after('vip_price');
        });
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn(['end_time', 'event_type', 'organizer', 'vip_price', 'vip_quota']);
        });
    }
};