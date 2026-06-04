<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateProjectSuppliersTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('project_suppliers', function(Blueprint $table)
		{
			$table->integer('id', true)->comment('プロジェクト発注ID');
			$table->integer('project_detail_id')->comment('プロジェクト明細ID');
			$table->integer('supplier_number')->comment('発注先番号');
			$table->integer('company_id')->comment('会社ID');
			$table->integer('order_price')->nullable()->comment('発注金額');
			$table->date('payment_date')->nullable()->comment('支払予定日');
			$table->integer('payment_status')->comment('支払状態');
			$table->integer('user_id')->comment('担当者');
			$table->text('note', 65535)->nullable()->comment('備考');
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
		Schema::drop('project_suppliers');
	}

}
