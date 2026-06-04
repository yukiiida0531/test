<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateNoticesTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('notices', function(Blueprint $table)
		{
			$table->integer('id', true)->comment('お知らせID');
			$table->integer('dept_id')->nullable()->comment('対象部署');
			$table->integer('user_id')->comment('作成者');
			$table->text('title', 65535)->comment('タイトル');
			$table->text('text', 65535)->comment('本文');
			$table->date('started_date')->nullable()->comment('掲載開始日');
			$table->date('ended_date')->nullable()->comment('掲載終了日');
			$table->boolean('is_stopped')->default(0)->comment('停止中');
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
		Schema::drop('notices');
	}

}
