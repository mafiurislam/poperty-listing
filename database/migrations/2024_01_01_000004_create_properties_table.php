<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('properties', function (Blueprint $table) {
            $table->id();
            $table->foreignId('seller_profile_id')->constrained('seller_profiles')->onDelete('cascade');
            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');
            $table->decimal('price', 15, 2);
            $table->enum('status', ['draft', 'pending_payment', 'payment_submitted', 'pending_admin_approval', 'approved', 'rejected', 'expired'])->default('pending_payment');
            $table->string('payment_screenshot')->nullable();
            $table->text('admin_remarks')->nullable();
            $table->enum('listing_type', ['rent', 'sale'])->default('rent');
            $table->decimal('area', 10, 2);
            $table->string('area_unit')->default('sqft'); // sqft, katha, bigha
            $table->integer('bedrooms')->nullable();
            $table->integer('bathrooms')->nullable();
            $table->integer('parking')->default(0);
            $table->string('address');
            $table->string('city');
            $table->string('locality')->nullable();
            $table->string('state')->default('West Bengal');
            $table->text('google_maps_link')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->json('features')->nullable(); // wifi, security, lift, backup generator, water supply, gas supply, gym, pool, furnished, semi-furnished
            $table->integer('views_count')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('properties');
    }
};
