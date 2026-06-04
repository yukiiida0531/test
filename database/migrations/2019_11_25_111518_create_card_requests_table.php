<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateCardRequestsTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('card_requests', function(Blueprint $table)
		{
			$table->increments('id')->comment('休暇申請ID');
			$table->char('code', 6)->comment('管理コード');
			$table->integer('user_id')->comment('担当者ID');
			$table->date('request_date')->comment('申請日');
			$table->integer('number_of_cards')->comment('枚数');
			$table->date('receipt_date')->comment('受取日');
			$table->text('note', 65535)->nullable()->comment('事由');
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
		Schema::drop('card_requests');
	}

}
