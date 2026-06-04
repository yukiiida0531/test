<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateProjectDetailsTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('project_details', function(Blueprint $table)
		{
			$table->integer('id', true)->comment('プロジェクト明細ID');
			$table->char('project_id', 7)->comment('プロジェクトID');
			$table->integer('detail_number')->unsigned()->comment('プロジェクト明細番号');
			$table->text('note', 65535)->nullable()->comment('備考');
			$table->string('client_pic', 32)->nullable()->comment('受注先担当');
			$table->integer('user_id')->nullable()->comment('責任者');
			$table->string('transfer_to', 64)->comment('振込先');
			$table->string('subject', 64)->comment('件名');
			$table->text('work_description', 65535)->nullable()->comment('作業内容');
			$table->integer('progress')->nullable()->comment('進捗');
			$table->boolean('billable')->nullable()->default(0)->comment('請求可');
			$table->date('started_date')->comment('開始日');
			$table->date('order_date')->nullable()->comment('受注確定日');
			$table->date('acceptance_date')->nullable()->comment('検収予定日');
			$table->integer('quoted_price')->nullable()->comment('見積り金額');
			$table->text('billing_number', 65535)->nullable()->comment('請求項番');
			$table->date('billing_date')->nullable()->comment('請求日');
			$table->integer('billing_price')->nullable()->comment('請求金額');
			$table->integer('tax')->nullable()->comment('消費税');
			$table->integer('billing_total')->nullable()->comment('請求合計');
			$table->date('bill_sent_date')->nullable()->comment('請求書発送日');
			$table->integer('cut_off_day')->comment('締日');
			$table->integer('payment_term')->comment('	支払サイト(月)	');
			$table->integer('payment_day')->comment('支払日');
			$table->date('planned_deposit_date')->nullable()->comment('入金予定日');
			$table->date('deposit_date')->nullable()->comment('入金日');
			$table->integer('deposit_price')->nullable()->comment('入金額');
			$table->integer('handling_fee')->nullable()->comment('手数料');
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
		Schema::drop('project_details');
	}

}
