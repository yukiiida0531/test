<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateSuppliersTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('suppliers', function(Blueprint $table)
		{
			$table->integer('id', true)->comment('発注先ID');
			$table->integer('company_id')->unsigned()->comment('取引先ID');
			$table->string('dept', 32)->nullable()->comment('部署');
			$table->string('position', 32)->nullable()->comment('役職');
			$table->string('pic', 32)->nullable()->comment('担当者');
			$table->string('bank', 32)->comment('振込銀行');
			$table->string('branch', 32)->comment('支店');
			$table->integer('account_type')->comment('口座種別');
			$table->string('account_number', 7)->comment('口座番号');
			$table->string('account_holder', 32)->comment('口座名義');
			$table->integer('cut_off_day')->comment('締日');
			$table->integer('payment_term')->comment('支払サイト(月)');
			$table->integer('payment_day')->comment('支払日');
			$table->softDeletes()->comment('削除日時');
			$table->timestamps();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('suppliers');
	}

}
