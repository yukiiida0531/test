<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateProjectWorkingTimesTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('project_working_times', function(Blueprint $table)
		{
			$table->integer('id', true)->comment('プロジェクト作業時間ID');
			$table->integer('project_detail_id')->comment('プロジェクト明細ID');
			$table->string('user_id', 4)->comment('社員ID');
			$table->date('worked_date')->comment('作業日時');
			$table->integer('working_time')->comment('作業時間');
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
		Schema::drop('project_working_times');
	}

}
