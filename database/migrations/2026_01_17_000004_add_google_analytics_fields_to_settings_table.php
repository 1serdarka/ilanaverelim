<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->string('google_analytics_id')->nullable()->after('sms_verification_active');
            $table->string('google_tag_manager_id')->nullable()->after('google_analytics_id');
            $table->boolean('google_analytics_active')->default(true)->after('google_tag_manager_id');
            $table->boolean('google_analytics_anonymize_ip')->default(true)->after('google_analytics_active');
            $table->boolean('google_analytics_ecommerce')->default(false)->after('google_analytics_anonymize_ip');
            $table->text('google_analytics_custom_code')->nullable()->after('google_analytics_ecommerce');
        });
    }

    public function down()
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn([
                'google_analytics_id',
                'google_tag_manager_id',
                'google_analytics_active',
                'google_analytics_anonymize_ip',
                'google_analytics_ecommerce',
                'google_analytics_custom_code',
            ]);
        });
    }
};
