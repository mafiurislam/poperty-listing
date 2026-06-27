<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seller_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('business_name')->nullable();
            $table->text('bio')->nullable();
            $table->string('profile_photo')->nullable();
            $table->string('aadhar_number', 12)->nullable();
            $table->string('pan_number', 10)->nullable();
            $table->string('kyc_document')->nullable(); // file path
            $table->string('kyc_document_type')->nullable(); // aadhar/pan/voter_id
            $table->enum('kyc_status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->string('membership_screenshot')->nullable();
            $table->enum('membership_status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->date('membership_approved_at')->nullable();
            $table->string('rejection_reason')->nullable();
            $table->string('whatsapp_number', 15)->nullable();
            $table->string('website')->nullable();
            $table->integer('total_listings')->default(0);
            $table->integer('total_views')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seller_profiles');
    }
};
