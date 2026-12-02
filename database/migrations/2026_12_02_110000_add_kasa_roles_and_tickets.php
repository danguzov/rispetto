<?php

use Database\Seeders\KasaKitchenSeeder;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('kasa_role')->default('waiter')->after('password');
        });

        Schema::create('kasa_tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('status')->default('sent')->index();
            $table->json('lines');
            $table->timestamp('started_at')->nullable();
            $table->timestamps();
        });

        Artisan::call('db:seed', [
            '--class' => KasaKitchenSeeder::class,
            '--force' => true,
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kasa_tickets');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('kasa_role');
        });
    }
};
