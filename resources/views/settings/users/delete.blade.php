@extends('layout.v3.session')
@section('content')

    <form method="POST" action="{{ route('settings.users.destroy',$user->id) }}" accept-charset="UTF-8" class="form-horizontal" id="destroy">
        <input name="_token" type="hidden" value="{{ csrf_token() }}">
        <input type="hidden" name="_from" value="{{ $from }}" />
        <div class="row">
            <div class="col-lg-6 offset-lg-3 col-md-12 col-sm-12">
                <div class="card card-danger card-outline">
                    <div class="card-header">
                        <h3 class="card-title">{{ trans('form.delete_user', ['email' => $user->email]) }}</h3>
                    </div>
                    <div class="card-body">
                        <p class="text-danger">
                            {{ trans('form.permDeleteWarning') }}
                        </p>

                        <p>
                            {{ trans('form.user_areYouSure', ['email' => $user->email]) }}
                        </p>
                    </div>
                    <div class="card-footer text-end">
                        <a href="{{ URL::previous() }}" class="btn-outline-secondary btn">{{ trans('form.cancel') }}</a>
                        <input type="submit" name="submit"
                               value="{{ trans('form.deletePermanently') }}" class="btn btn-danger text-end delete-user"/>
                    </div>


                </div>
            </div>
        </div>
    </form>
@endsection
@section('scripts')
    @vite(['js/pages/generic.js'])
    <!-- just a bit of inline code -->
     <script nonce="{{ $JS_NONCE }}">
        var confirmText= '{{ __('firefly.are_you_sure') }}';
        $(function () {
            "use strict";
            $('.delete-user').click(function () {
                return confirm(confirmText);
            });
        });
    </script>
@endsection
