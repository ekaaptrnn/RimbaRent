<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->boolean('identity_verified')->default(false)->after('handover_note');
            $table->text('identity_verification_note')->nullable()->after('identity_verified');
            $table->string('payment_method', 30)->nullable()->after('payment_status');
            $table->string('payment_proof_path')->nullable()->after('payment_method');
            $table->timestamp('payment_verified_at')->nullable()->after('payment_proof_path');
        });

        Schema::table('booking_items', function (Blueprint $table) {
            $table->string('evidence_path')->nullable()->after('note');
        });

        Schema::create('equipment_maintenances', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('equipment_id');
            $table->unsignedInteger('quantity');
            $table->text('reason');
            $table->string('photo_path')->nullable();
            $table->enum('status', ['PENDING', 'IN_PROGRESS', 'RESOLVED'])->default('PENDING');
            $table->text('resolution_note')->nullable();
            $table->unsignedBigInteger('reported_by_id')->nullable();
            $table->unsignedBigInteger('resolved_by_id')->nullable();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();

            $table->foreign('equipment_id')->references('id')->on('equipment')->onDelete('cascade');
            $table->foreign('reported_by_id')->references('id')->on('users')->nullOnDelete();
            $table->foreign('resolved_by_id')->references('id')->on('users')->nullOnDelete();
            $table->index(['status', 'equipment_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('equipment_maintenances');
        Schema::table('booking_items', function (Blueprint $table) {
            $table->dropColumn('evidence_path');
        });
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn([
                'identity_verified', 'identity_verification_note',
                'payment_method', 'payment_proof_path', 'payment_verified_at',
            ]);
        });
    }
};