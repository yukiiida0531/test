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
			$table->integer('id', true)->comment('請求ID');
			$table->integer('project_detail_id')->comment('プロジェクト明細ID');
			$table->date('billing_date')->comment('請求日');
			$table->integer('billing_price')->comment('請求金額');
			$table->integer('tax')->comment('消費税');
			$table->integer('project_total_bill_id')->nullable()->comment('合計請求書ID');
			$table->text('note', 65535)->nullable()->comment('特記事項');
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
