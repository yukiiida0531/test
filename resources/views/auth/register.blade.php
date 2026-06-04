@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('社員登録') }}</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="form-group row">
                            <label for="employee_code" class="col-md-4 col-form-label text-md-right">{{ __('社員コード') }}</label>

                            <div class="col-md-6">
                                <input id="employee_code" type="text" class="form-control{{ $errors->has('employee_code') ? ' is-invalid' : '' }}" name="employee_code" value="{{ old('employee_code') }}" required autofocus>

                                @if ($errors->has('employee_code'))
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $errors->first('employee_code') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="last_name" class="col-md-4 col-form-label text-md-right">{{ __('姓') }}</label>

                            <div class="col-md-6">
                                <input id="last_name" type="text" class="form-control{{ $errors->has('last_name') ? ' is-invalid' : '' }}" name="last_name" value="{{ old('last_name') }}" required autofocus>

                                @if ($errors->has('last_name'))
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $errors->first('last_name') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="first_name" class="col-md-4 col-form-label text-md-right">{{ __('名') }}</label>

                            <div class="col-md-6">
                                <input id="first_name" type="text" class="form-control{{ $errors->has('first_name') ? ' is-invalid' : '' }}" name="first_name" value="{{ old('first_name') }}" required autofocus>

                                @if ($errors->has('first_name'))
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $errors->first('first_name') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="groupCompany" class="col-md-4 col-form-label text-md-right">{{ __('所属会社') }}</label>

                            <div class="col-md-6">
                                <input id="groupCompany" type="text" class="form-control{{ $errors->has('groupCompany') ? ' is-invalid' : '' }}" name="group_company_id" value="{{ old('group_company_id') }}" required autofocus>

                                @if ($errors->has('groupCompany'))
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $errors->first('groupCompany') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="dept" class="col-md-4 col-form-label text-md-right">{{ __('所属部署') }}</label>

                            <div class="col-md-6">
                                <input id="dept" type="text" class="form-control{{ $errors->has('dept') ? ' is-invalid' : '' }}" name="dept_id" value="{{ old('dept_id') }}" required autofocus>

                                @if ($errors->has('dept'))
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $errors->first('dept') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="boss" class="col-md-4 col-form-label text-md-right">{{ __('上司') }}</label>

                            <div class="col-md-6">
                                <input id="boss" type="text" class="form-control{{ $errors->has('boss') ? ' is-invalid' : '' }}" name="boss_id" value="{{ old('boss_id') }}" required autofocus>

                                @if ($errors->has('boss'))
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $errors->first('boss') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="role" class="col-md-4 col-form-label text-md-right">{{ __('ロール') }}</label>

                            <div class="col-md-6">
                                <input id="role" type="text" class="form-control{{ $errors->has('role') ? ' is-invalid' : '' }}" name="role" value="{{ old('role') }}" required autofocus>

                                @if ($errors->has('role'))
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $errors->first('role') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="password" class="col-md-4 col-form-label text-md-right">{{ __('パスワード') }}</label>

                            <div class="col-md-6">
                                <input id="password" type="password" class="form-control{{ $errors->has('password') ? ' is-invalid' : '' }}" name="password" required>

                                @if ($errors->has('password'))
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $errors->first('password') }}</strong>
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="form-group row">
                            <label for="password-confirm" class="col-md-4 col-form-label text-md-right">{{ __('確認用パスワード') }}</label>

                            <div class="col-md-6">
                                <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required>
                            </div>
                        </div>

                        <div class="form-group row mb-0">
                            <div class="col-md-6 offset-md-4">
                                <button type="submit" class="btn btn-primary">
                                    {{ __('登録') }}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
