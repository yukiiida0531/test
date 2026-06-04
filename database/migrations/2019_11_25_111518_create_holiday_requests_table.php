<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateHolidayRequestsTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('holiday_requests', function(Blueprint $table)
		{
			$table->increments('id')->comment('休暇申請ID');
			$table->char('code', 6)->comment('管理コード');
			$table->integer('user_id')->comment('担当者ID');
			$table->date('request_date')->comment('申請日');
			$table->integer('type')->comment('申請種別');
			$table->boolean('class')->nullable()->comment('区分');
			$table->date('start_date')->comment('取得開始日');
			$table->date('end_date')->comment('取得終了日');
			$table->time('_start_time')->nullable()->comment('取得開始時間');
			$table->time('_end_time')->nullable()->comment('取得終了時間');
			$table->string('number_of_days', 4)->comment('取得日数');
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
		Schema::drop('holiday_requests');
	}

}
