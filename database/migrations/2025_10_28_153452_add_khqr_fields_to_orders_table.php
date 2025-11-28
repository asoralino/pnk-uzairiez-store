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
        Schema::table('orders', function (Blueprint $table) {
            // KHQR transaction ID - similar to Stripe transaction ID
            $table->string('khqr_transaction_id')->nullable()->after('transaction_id');

            // KHQR QR code string - the actual QR code data
            $table->text('khqr_qr_code')->nullable()->after('khqr_transaction_id');

            // KHQR MD5 hash - used for transaction verification
            $table->string('khqr_md5', 32)->nullable()->after('khqr_qr_code');

            // KHQR expiration timestamp
            $table->timestamp('khqr_expires_at')->nullable()->after('khqr_md5');

            // Optional: Store the KHQR deep link URL
            $table->string('khqr_deep_link')->nullable()->after('khqr_expires_at');

            // Optional: Track KHQR transaction status
            $table->enum('khqr_status', ['pending', 'completed', 'expired', 'failed'])
                ->default('pending')
                ->after('khqr_deep_link');

            // Optional: Store Bakong account ID used
            $table->string('khqr_bakong_account')->nullable()->after('khqr_status');

            // Add index for faster MD5 lookups during transaction verification
            $table->index('khqr_md5');

            // Add index for transaction ID lookups
            $table->index('khqr_transaction_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Drop indexes first
            $table->dropIndex(['khqr_md5']);
            $table->dropIndex(['khqr_transaction_id']);

            // Drop columns
            $table->dropColumn([
                'khqr_transaction_id',
                'khqr_qr_code',
                'khqr_md5',
                'khqr_expires_at',
                'khqr_deep_link',
                'khqr_status',
                'khqr_bakong_account'
            ]);
        });
    }
};
