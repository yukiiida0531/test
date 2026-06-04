<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateClientsTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('clients', function(Blueprint $table)
		{
			$table->integer('id', true)->comment('受注先ID');
			$table->integer('company_id')->unsigned()->comment('取引先ID');
			$table->string('dept', 32)->nullable()->comment('部署');
			$table->string('position', 32)->nullable()->comment('役職');
			$table->string('pic', 32)->nullable()->comment('担当者');
			$table->string('transfer_to', 64)->comment('振込先');
			$table->integer('cut_off_day')->comment('締日');
			$table->integer('payment_term')->comment('支払サイト(月)');
			$table->integer('payment_day')->comment('支払日');
			$table->integer('payment_type')->comment('支払種別');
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
		Schema::drop('clients');
	}

}
