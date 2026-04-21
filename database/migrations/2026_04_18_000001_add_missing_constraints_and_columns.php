<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;


return new class extends Migration {
    public function up(): void
    {
        Schema::table('freelancer_profiles', function (Blueprint $table) {
            $table->unique('user_id');
            $table->json('skills_summary')->nullable()->after('portfolio_links');
        });

        Schema::table('bids', function (Blueprint $table) {
            $table->unique(['project_id', 'freelancer_id']);
        });

        Schema::table('api_logs', function (Blueprint $table) {
            $table->string('ip_address', 45)->nullable()->after('user_id');
            $table->text('user_agent')->nullable()->after('ip_address');
        });
    }

    public function down(): void
    {
        Schema::table('freelancer_profiles', function (Blueprint $table) {
            $table->dropUnique(['user_id']);
            $table->dropColumn('skills_summary');
        });

        Schema::table('bids', function (Blueprint $table) {
            $table->dropUnique(['project_id', 'freelancer_id']);
        });

        Schema::table('api_logs', function (Blueprint $table) {
            $table->dropColumn(['ip_address', 'user_agent']);
        });
    }
};
