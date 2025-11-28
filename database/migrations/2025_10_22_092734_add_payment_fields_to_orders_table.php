<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('payment_method')->nullable()->after('status'); // stripe, paypal, khqr, cod
            $table->string('payment_status')->default('pending')->after('payment_method'); // pending, paid, failed, refunded
            $table->string('transaction_id')->nullable()->after('payment_status');
            $table->string('payment _gateway_response')->nullable()->after('transaction_id');
            $table->json('billing_address')->nullable()->after('shipping_address');
            $table->string('card_last4')->nullable()->after('billing_address');
            $table->string('card_brand')->nullable()->after('card_last4');
        });
    }

    public function down()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'payment_method',
                'payment_status',
                'transaction_id',
                'payment_gateway_response',
                'billing_address',
                'card_last4',
                'card_brand'
            ]);
        });
    }
};
