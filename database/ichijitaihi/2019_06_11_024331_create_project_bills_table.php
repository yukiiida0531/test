<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateProjectBillsTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('project_bills', function(Blueprint $table)
		{
			$table->integer('id')->primary()->comment('請求ID');
			$table->integer('project_detail_id')->comment('プロジェクト明細ID');
			$table->string('subject', 64)->comment('件名');
			$table->date('billing_date')->comment('請求日');
			$table->integer('billing_price')->comment('請求金額');
			$table->text('note', 65535)->comment('備考');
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
		Schema::drop('project_bills');
	}

}
