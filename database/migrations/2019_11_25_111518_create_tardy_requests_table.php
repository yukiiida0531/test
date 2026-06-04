<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateTardyRequestsTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('tardy_requests', function(Blueprint $table)
		{
			$table->increments('id')->comment('休暇申請ID');
			$table->char('code', 6)->comment('管理コード');
			$table->integer('user_id')->comment('担当者ID');
			$table->date('request_date')->comment('申請日');
			$table->integer('public_type')->comment('公私');
			$table->integer('type')->comment('申請種別');
			$table->date('date')->comment('取得日');
			$table->char('start_time', 5)->nullable()->comment('取得開始時間');
			$table->char('end_time', 5)->nullable()->comment('取得終了時間');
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
		Schema::drop('tardy_requests');
	}

}
