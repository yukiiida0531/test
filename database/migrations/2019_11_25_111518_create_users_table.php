<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateUsersTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('users', function(Blueprint $table)
		{
			$table->integer('id', true)->comment('ユーザID');
			$table->char('employee_code', 4)->unique('employee_code')->comment('社員コード');
			$table->string('password')->comment('パスワード');
			$table->string('last_name', 32)->nullable()->comment('姓');
			$table->string('first_name', 32)->nullable()->comment('名');
			$table->string('email')->nullable()->comment('メールアドレス');
			$table->dateTime('email_verified_at')->nullable();
			$table->string('group_company_id', 1)->nullable()->comment('会社ID');
			$table->char('dept_id', 3)->nullable()->comment('部署ID');
			$table->boolean('status')->comment('雇用形態');
			$table->boolean('approval_rank')->comment('承認ランク');
			$table->integer('boss_id')->nullable()->comment('上司');
			$table->string('remember_token', 100)->nullable()->comment('リメンバトークン');
			$table->dateTime('last_login_at')->nullable()->comment('最終ログイン日時');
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
		Schema::drop('users');
	}

}
