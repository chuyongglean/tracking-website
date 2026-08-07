<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Payment methods are how a customer settles a clearance fee on a held
 * shipment. PaymentController and the customer-facing deposit/payment pages
 * read and write these columns, but no migration ever created them, so saving
 * a payment method failed with "Unknown column 'methodtype'".
 */
class AddPaymentDetailColumnsToWdmethodsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('wdmethods', function (Blueprint $table) {
            $columns = [
                'methodtype'     => fn () => $table->string('methodtype')->nullable(),
                'charges_amount' => fn () => $table->decimal('charges_amount', 15, 2)->nullable(),
                'charges_type'   => fn () => $table->string('charges_type')->nullable(),
                'img_url'        => fn () => $table->string('img_url')->nullable(),
                'bankname'       => fn () => $table->string('bankname')->nullable(),
                'account_name'   => fn () => $table->string('account_name')->nullable(),
                'account_number' => fn () => $table->string('account_number')->nullable(),
                'swift_code'     => fn () => $table->string('swift_code')->nullable(),
                'wallet_address' => fn () => $table->string('wallet_address')->nullable(),
                'barcode'        => fn () => $table->string('barcode')->nullable(),
                'network'        => fn () => $table->string('network')->nullable(),
                'defaultpay'     => fn () => $table->string('defaultpay')->nullable(),
            ];

            foreach ($columns as $name => $add) {
                if (!Schema::hasColumn('wdmethods', $name)) {
                    $add();
                }
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('wdmethods', function (Blueprint $table) {
            $table->dropColumn([
                'methodtype', 'charges_amount', 'charges_type', 'img_url',
                'bankname', 'account_name', 'account_number', 'swift_code',
                'wallet_address', 'barcode', 'network', 'defaultpay',
            ]);
        });
    }
}
