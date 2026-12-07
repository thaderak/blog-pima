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
        Schema::table('users', function (Blueprint $table): void {
            $table->string('phone', 30)->nullable()->after('email');
            $table->string('city', 120)->nullable()->after('phone');
            $table->text('bio')->nullable()->after('city');
            $table->string('preferred_weave', 30)->nullable()->after('bio');
            $table->string('avatar_color', 30)->default('charcoal')->after('preferred_weave');
            $table->boolean('newsletter_subscribed')->default(true)->after('avatar_color');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn([
                'phone',
                'city',
                'bio',
                'preferred_weave',
                'avatar_color',
                'newsletter_subscribed',
            ]);
        });
    }
};
