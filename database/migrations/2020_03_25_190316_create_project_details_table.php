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
			$table->boolean('detail_number')->comment('プロジェクト明細番号');
			$table->text('note', 65535)->nullable()->comment('備考');
			$table->string('client_pic', 32)->nullable()->comment('受注先担当');
			$table->integer('dept_id')->comment('部署ID');
			$table->integer('representative_id')->comment('責任者');
			$table->string('transfer_to', 64)->comment('振込先');
			$table->string('subject', 64)->comment('件名');
			$table->text('work_description', 65535)->nullable()->comment('作業内容');
			$table->boolean('progress')->default(1)->comment('進捗');
			$table->date('started_date')->comment('開始日');
			$table->integer('budget')->nullable()->comment('予算');
			$table->date('order_date')->nullable()->comment('受注確定日');
			$table->text('order_number', 65535)->nullable()->comment('注文番号');
			$table->date('acceptance_date')->nullable()->comment('検収予定日');
			$table->integer('bill_display_month')->nullable()->comment('請求書自動表記年月');
			$table->boolean('bill_status')->default(1)->comment('請求状態');
			$table->text('billing_number', 65535)->nullable()->comment('請求項番');
			$table->date('billing_date')->nullable()->comment('請求日');
			$table->date('bill_sent_date')->nullable()->comment('請求書発送日');
			$table->integer('cut_off_day')->comment('締日');
			$table->integer('payment_term')->comment('	支払サイト(月)	');
			$table->integer('payment_day')->comment('支払日');
			$table->date('planned_deposit_date')->nullable()->comment('入金予定日');
			$table->date('deposit_date')->nullable()->comment('入金日');
			$table->integer('deposit_price')->nullable()->comment('入金額');
			$table->integer('handling_fee')->nullable()->comment('手数料');
			$table->integer('accounted_status')->nullable()->comment('計上済状態');
			$table->integer('parent_id')->nullable()->comment('親プロジェクト明細ID');
			$table->integer('child_id')->nullable()->comment('子プロジェクト明細ID');
			$table->integer('confirmed_quotation_id')->nullable()->comment('確定見積ID');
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
