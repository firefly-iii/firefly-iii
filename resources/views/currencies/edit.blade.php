@extends('layout.v3.session')
@section('content')
    <form method="post" action="{{ route('currencies.update',$currency->id) }}" class="form-horizontal"
          accept-charset="UTF-8"
          enctype="multipart/form-data">
        <input type="hidden" name="_token" value="{{ csrf_token() }}"/>
        <input type="hidden" name="_from" value="{{ $from }}" />
        <input type="hidden" name="id" value="{{ $currency->id }}"/>
        <div class="row">
            <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                <div class="card mb-2">
                    <div class="card-header">
                        <h3 class="card-title">{{ __('firefly.mandatoryFields') }}</h3>
                    </div>
                    <div class="card-body">
                        {!! ExpandedForm::text('name', $currency->name,['maxlength' =>  48]) !!}
                        {!! ExpandedForm::text('symbol', $currency->symbol,['maxlength' =>  51]) !!}
                        {!! ExpandedForm::text('code', $currency->code,['maxlength' =>  51]) !!}
                        {!! ExpandedForm::integer('decimal_places', $currency->decimal_places,['maxlength' =>  2,'min' => 0,'max' => 12]) !!}
                        {!! ExpandedForm::checkbox('enabled', null, $currency->enabled) !!}
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">

                {{-- panel for options --}}
                <div class="card mb-2">
                    <div class="card-header">
                        <h3 class="card-title">{{ __('firefly.options') }}</h3>
                    </div>
                    <div class="card-body">
                        {!! ExpandedForm::optionsList('update','currency') !!}
                    </div>
                    <div class="card-footer text-end">
                        <button type="submit" class="btn btn-success">
                            {{ __('firefly.update_currency') }}
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </form>
@endsection
@section('scripts')
    @vite(['js/pages/generic.js'])
@endsection
