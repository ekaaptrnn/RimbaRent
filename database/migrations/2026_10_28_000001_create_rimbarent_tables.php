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
        // 1. Categories
        Schema::create('categories', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('name')->unique();
            $table->timestamps();
        });

        // 2. Equipment
        Schema::create('equipment', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('category_id');
            $table->string('name');
            $table->text('description');
            $table->text('image_url')->nullable();
            $table->integer('total_stock');
            $table->integer('daily_rate');
            $table->integer('deposit')->default(0);
            $table->integer('replacement_price');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->foreign('category_id')->references('id')->on('categories')->onDelete('cascade');
            $table->index('category_id');
            $table->index('is_active');
        });

        // 3. Packages
        Schema::create('packages', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('name');
            $table->text('description');
            $table->text('image_url')->nullable();
            $table->integer('daily_rate');
            $table->integer('deposit')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 4. Package Items
        Schema::create('package_items', function (Blueprint $table) {
            $table->string('package_id');
            $table->string('equipment_id');
            $table->integer('qty');

            $table->primary(['package_id', 'equipment_id']);
            $table->foreign('package_id')->references('id')->on('packages')->onDelete('cascade');
            $table->foreign('equipment_id')->references('id')->on('equipment')->onDelete('cascade');
        });

        // 5. Bookings
        Schema::create('bookings', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('code')->unique();
            $table->unsignedBigInteger('user_id')->nullable();

            $table->string('contact_name');
            $table->string('contact_email');
            $table->string('contact_phone');

            $table->date('start_date');
            $table->date('end_date');
            $table->integer('days');

            $table->string('package_id')->nullable();
            $table->integer('package_qty')->default(1);

            $table->integer('subtotal');
            $table->integer('deposit');
            $table->boolean('protection')->default(false);
            $table->integer('protection_fee')->default(0);
            $table->integer('total_price');
            $table->integer('fine_total')->default(0);

            $table->enum('status', [
                'PENDING_PAYMENT',
                'CONFIRMED',
                'PICKED_UP',
                'RETURNED',
                'COMPLETED',
                'CANCELLED',
                'EXPIRED'
            ])->default('PENDING_PAYMENT');

            $table->enum('payment_status', [
                'UNPAID',
                'PAID',
                'PARTIAL_REFUND',
                'REFUNDED'
            ])->default('UNPAID');

            $table->timestamp('paid_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('picked_up_at')->nullable();
            $table->timestamp('returned_at')->nullable();
            $table->text('handover_note')->nullable();

            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
            $table->foreign('package_id')->references('id')->on('packages')->onDelete('set null');

            $table->index('user_id');
            $table->index('status');
            $table->index(['start_date', 'end_date', 'status']);
            $table->index('contact_email');
        });

        // 6. Booking Items
        Schema::create('booking_items', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('booking_id');
            $table->string('equipment_id');
            $table->integer('qty');
            $table->integer('unit_price');
            $table->enum('condition', ['OK', 'DAMAGED', 'LOST'])->default('OK');
            $table->integer('fine_amount')->default(0);
            $table->text('note')->nullable();
            $table->timestamps();

            $table->foreign('booking_id')->references('id')->on('bookings')->onDelete('cascade');
            $table->foreign('equipment_id')->references('id')->on('equipment')->onDelete('cascade');

            $table->index('booking_id');
            $table->index('equipment_id');
        });

        // 7. Cancel Requests
        Schema::create('cancel_requests', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('booking_id');
            $table->text('reason');
            $table->enum('status', ['PENDING', 'APPROVED', 'REJECTED'])->default('PENDING');
            $table->integer('refund_amount')->default(0);
            $table->text('admin_note')->nullable();
            $table->unsignedBigInteger('decided_by_id')->nullable();
            $table->timestamp('decided_at')->nullable();
            $table->timestamps();

            $table->foreign('booking_id')->references('id')->on('bookings')->onDelete('cascade');
            $table->foreign('decided_by_id')->references('id')->on('users')->onDelete('set null');

            $table->index('status');
            $table->index('booking_id');
        });

        // 8. Articles
        Schema::create('articles', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('excerpt');
            $table->longText('content');
            $table->text('cover_url')->nullable();
            $table->unsignedBigInteger('author_id');
            $table->timestamp('published_at')->nullable();
            $table->timestamps();

            $table->foreign('author_id')->references('id')->on('users')->onDelete('cascade');
            $table->index('published_at');
        });

        // 9. Activity Logs
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->unsignedBigInteger('actor_id');
            $table->string('action');
            $table->string('entity');
            $table->string('entity_id')->nullable();
            $table->text('detail')->nullable();
            $table->timestamps();

            $table->foreign('actor_id')->references('id')->on('users')->onDelete('cascade');
            $table->index('actor_id');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('articles');
        Schema::dropIfExists('cancel_requests');
        Schema::dropIfExists('booking_items');
        Schema::dropIfExists('bookings');
        Schema::dropIfExists('package_items');
        Schema::dropIfExists('packages');
        Schema::dropIfExists('equipment');
        Schema::dropIfExists('categories');
    }
};
