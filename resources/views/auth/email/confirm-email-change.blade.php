@extends('layout.v3.auth')
@section('content')

    @if(session()->has('error'))
        <div class="alert alert-danger" role="alert">
            {{ session('error') }}
        </div>
    @endif

    @if(session('logoutMessage'))
        <div class="alert alert-primary" role="alert">
            {{ session('logoutMessage') }}
        </div>
    @endif

    <div class="card mb-2">
        <div class="card-body login-card-body">
            <p class="login-box-msg">{{ trans('firefly.confirm_email_change_intro') }}</p>

            <form action="{{ route('profile.confirm-email-change.post') }}" method="post">
                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                <input type="hidden" name="token" value="{{ $token }}">
                <div class="input-group mb-2">
                    <input type="password" class="form-control" required placeholder="{{ trans('form.password') }}" name="password"/>
                    <div class="input-group-text"> <em class="bi bi-lock"></em> </div>
                </div>
                <div class="row mt-3">
                    <div class="col">
                        <button type="submit" class="btn btn-primary btn-block">{{ trans('firefly.change_your_email') }}</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

