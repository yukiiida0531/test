<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateProjectTotalBillsTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('project_total_bills', function(Blueprint $table)
		{
			$table->integer('id', true)->comment('請求ID');
			$table->char('group_company_id', 1)->comment('グループ会社ID');
			$table->char('total_bill_code', 8)->comment('合計請求書コード');
			$table->text('title', 65535)->comment('件名');
			$table->date('billing_date')->comment('請求日');
			$table->integer('billing_price')->comment('請求金額');
			$table->integer('tax')->comment('消費税');
			$table->text('note', 65535)->nullable()->comment('特記事項');
			$table->integer('bill_status')->nullable()->default(1)->comment('請求状態');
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
		Schema::drop('project_total_bills');
	}

}
