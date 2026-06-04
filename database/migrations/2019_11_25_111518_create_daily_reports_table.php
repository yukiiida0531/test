<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateDailyReportsTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('daily_reports', function(Blueprint $table)
		{
			$table->increments('id')->comment('日報ID');
			$table->integer('monthly_report_id')->comment('月報ID');
			$table->boolean('day')->comment('日');
			$table->char('start_time', 5)->nullable()->comment('始業時間');
			$table->char('end_time', 5)->nullable()->comment('終業時間');
			$table->char('out_time', 5)->nullable()->comment('外出時間');
			$table->char('in_time', 5)->nullable()->comment('入出時間');
			$table->integer('break_minutes')->nullable()->comment('休憩時間');
			$table->integer('tardy_minutes')->nullable()->comment('遅刻時間');
			$table->integer('leave_minutes')->nullable()->comment('外出時間');
			$table->integer('leave_early_minutes')->nullable()->comment('早退時間');
			$table->integer('working_minutes')->nullable()->comment('労働時間');
			$table->integer('over_minutes')->nullable()->comment('残業時間');
			$table->integer('late_night_over_minutes')->nullable()->comment('深夜残業時間');
			$table->integer('paid_holiday_class')->nullable()->comment('有休時間');
			$table->integer('toil_minutes')->nullable()->comment('振休時間');
			$table->integer('special_holiday_minutes')->nullable()->comment('特休時間');
			$table->integer('absence_minutes')->nullable()->comment('欠勤時間');
			$table->text('note', 65535)->nullable()->comment('特記事項');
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
		Schema::drop('daily_reports');
	}

}
