@extends('layout.v3.session')
@section('content')

    <form method="POST" action="{{ route('recurring.destroy',$recurrence->id) }}" accept-charset="UTF-8" class="form-horizontal" id="destroy">
        <input name="_token" type="hidden" value="{{ csrf_token() }}">
        <input type="hidden" name="_from" value="{{ $from }}" />
        <div class="row">
            <div class="col-lg-6 offset-lg-3 col-md-12 col-sm-12">
                <div class="card card-danger card-outline">
                    <div class="card-header">
                        <h3 class="card-title">{{ trans('form.delete_recurring', ['title' => $recurrence->title]) }}</h3>
                    </div>
                    <div class="card-body">
                        <p class="text-danger">
                            {{ trans('form.permDeleteWarning') }}
                        </p>

                        <p>
                            {{ trans('form.recurring_areYouSure',  ['title' => $recurrence->title]) }}
                        </p>

                        <p>
                            @if($journalsCreated > 0)
                                {{ Lang::choice('form.recurring_keep_transactions', $journalsCreated, ['count' => $journalsCreated]) }}
                            @endif
                        </p>
                    </div>
                    <div class="card-footer text-end">
                        <a href="{{ URL::previous() }}" class="btn-outline-secondary btn">{{ trans('form.cancel') }}</a>
                        <input type="submit" name="submit" value="{{ trans('form.deletePermanently') }}" class="btn btn-danger text-end"/>
                    </div>
                </div>
            </div>
        </div>

    </form>
@endsection
@section('scripts')
    @vite(['js/pages/generic.js'])
@endsection
