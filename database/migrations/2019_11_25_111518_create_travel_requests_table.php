<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateTravelRequestsTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('travel_requests', function(Blueprint $table)
		{
			$table->increments('id')->comment('休暇申請ID');
			$table->char('code', 6)->comment('管理コード');
			$table->integer('user_id')->comment('担当者ID');
			$table->date('request_date')->comment('申請日');
			$table->integer('project_detail_id')->comment('プロジェクト詳細ID');
			$table->integer('prefecture')->comment('出張先都道府県');
			$table->text('destination', 65535)->comment('出張先');
			$table->text('purpose', 65535)->comment('出張目的');
			$table->date('start_date')->comment('出張開始日');
			$table->date('end_date')->comment('出張終了日');
			$table->dateTime('settlement_datetime')->comment('精算日時');
			$table->boolean('is_temp_payment')->default(0)->comment('仮払');
			$table->integer('temp_payment_price')->nullable()->comment('仮払金額');
			$table->dateTime('receipt_datetime')->nullable()->comment('仮払受取日時');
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
		Schema::drop('travel_requests');
	}

}
