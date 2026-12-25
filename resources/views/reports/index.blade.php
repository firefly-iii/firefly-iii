@extends('layout.v3.session')
@section('content')
    <div class="row" x-data="index">
        <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
            <form class="nodisablebutton" id="report-form" action="{{ route('reports.index.post') }}" method="post">
                <div class="card mb-2">
                    <x-elements.card-header-with-menu :cardTitle="__('firefly.reports')" :route="''" :linkTitle="''" />
                    <div class="card-body">
                        <p class="text-info">
                            {{ __('firefly.more_info_help') }}
                        </p>
                        <input type="hidden" name="_token" value="{{ csrf_token() }}" />
                        <div class="row mb-2">
                            <label for="inputReportType" class="col-sm-3 col-form-label">{{ __('firefly.report_type') }}</label>
                            <div class="col-sm-9">
                                <select name="report_type" class="form-select" id="inputReportType" x-model="reportType">
                                    <template x-for="currentReportType in reportTypes" :key="currentReportType">
                                        <option :selected="currentReportType === reportType" :value="currentReportType"
                                                :label="i18next.t('firefly.report_type_' + currentReportType)"
                                                x-text="i18next.t('firefly.report_type_' + currentReportType)"></option>
                                    </template>
                                </select>
                            </div>
                        </div>
                        <div class="row mb-2">
                            <label for="inputAccounts" class="col-sm-3 col-form-label">{{ __('firefly.report_included_accounts') }}</label>
                            <div class="col-sm-9" id="inputAccountsSelect">
                                <template x-if="loadingAccounts">
                                    <div class="text-center">
                                        <div class="spinner-border spinner-border-sm" role="status">
                                            <span class="visually-hidden">{{ __('firefly.thinking') }}</span>
                                        </div>
                                    </div>
                                </template>
                                <template x-if="!loadingAccounts">
                                    <combo-box search="fuzzy" placeholder="{{ __('firefly.report_included_accounts') }}">
                                        <select multiple name="accounts[]" class="form-select">
                                            <template x-for="group in accounts" :key="group.id">
                                                <optgroup :label="group.title">
                                                    <template x-for="account in group.items" :key="account.id">
                                                        <option :value="account.id" :label="account.name" x-text="account.name"></option>
                                                    </template>
                                                </optgroup>
                                            </template>
                                        </select>
                                    </combo-box>
                                </template>

                            </div>
                        </div>

                        <div class="row mb-2">
                            <label for="inputDateRange" class="col-sm-3 col-form-label">{{ __('firefly.report_date_range') }}</label>
                            <div class="col-sm-4">
                                <input type="date" value="{{ session('start')->format('Y-m-d') }}" class="form-control" name="start" id="dateRange-start" />
                            </div>
                            <div class="col-sm-1">
                                &nbsp;
                            </div>
                            <div class="col-sm-4">
                                <input type="date" value="{{ session('end')->format('Y-m-d') }}" class="form-control" name="end" id="dateRange-end" />
                            </div>
                        </div>
                        <div class="row mb-2">
                            <label for="__none__" class="col-sm-3 col-form-label">{{ __('firefly.report_preset_ranges') }}</label>

                            <div class="col-sm-9">
                                @foreach($months as $year => $data)
                                    <a href="#" class="date-select" data-start="{{ $data['start'] }}" data-end="{{ $data['end'] }}">{{ $year }}</a>
                                    @if(1 === $customFiscalYear || true === $customFiscalYear)
                                        <br />
                                        <a href="#" class="date-select" data-start="{{ $data['fiscal_start'] }}"
                                           data-end="{{ $data['fiscal_end'] }}">{{ $year }}
                                            ({{ __('firefly.fiscal_year') }})</a>
                                    @endif
                                    @if(0 === $customFiscalYear || false === $customFiscalYear)
                                        (<a href="#" class="date-select" data-start="{{ $year }}-01-01" data-end="{{ $year }}-03-31">Q1</a>,
                                        <a href="#" class="date-select" data-start="{{ $year }}-04-01" data-end="{{ $year }}-06-30">Q2</a>,
                                        <a href="#" class="date-select" data-start="{{ $year }}-07-01" data-end="{{ $year }}-09-30">Q3</a>,
                                        <a href="#" class="date-select" data-start="{{ $year }}-10-01" data-end="{{ $year }}-12-31">Q4</a>)
                                    @endif
                                    <ul class="list-inline">
                                        @foreach($data['months'] as $month)
                                            <li class="list-inline-item">
                                                <a data-start="{{ $month['start'] }}" data-end="{{ $month['end'] }}" class="date-select"
                                                   href="#">{{ $month['formatted'] }}</a>
                                            </li>
                                        @endforeach
                                    </ul>
                                @endforeach
                            </div>
                        </div>

                    </div>
                </div>
                <div class="card mb-2" id="extra-options-box">
                    <div class="card-header">
                        <h3 class="card-title">{{ __('firefly.reports_extra_options') }}</h3>
                    </div>
                    <div class="card-body" id="extra-options">
                    </div>
                    {{-- extra options loading indicator. --}}
                    <div class="overlay text-center m-2">
                        <div class="spinner-border spinner-border-sm" role="status">
                            <span class="visually-hidden">{{ __('firefly.thinking') }}</span>
                        </div>
                    </div>
                </div>
                <div class="card mb-2">
                    <div class="card-header">
                        <h3 class="card-title">{{ __('firefly.reports_submit') }}</h3>
                    </div>
                    <div class="card-body">
                        <div class="form-group">
                            <div class="col-sm-offset-3 col-sm-9">
                                <button type="submit" class="btn btn-outline-secondary">{{ __('firefly.submit') }}</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
            <div class="card mb-2">
                <div class="card-header">
                    <h3 class="card-title">{{ __('firefly.quick_link_reports') }}</h3>
                </div>
                <div class="card-body">
                    @if('' === $accountList)
                        <p class="text-danger">
                            {{ __('firefly.quick_link_needs_accounts') }}
                        </p>
                    @endif
                    @if('' !== $accountList)
                        <p>
                            {{ __('firefly.quick_link_examples') }}
                        </p>
                        <h4>{{ __('firefly.quick_link_default_report') }}</h4>
                        <ul>
                            <li>
                                <a href="{{ route('reports.report.default',[$accountList, 'currentMonthStart','currentMonthEnd']) }}">{{ __('firefly.report_this_month_quick') }}</a>
                            </li>
                            <li>
                                <a href="{{ route('reports.report.default',[$accountList, 'currentYearStart','currentYearEnd']) }}">{{ __('firefly.report_this_year_quick') }}</a>
                            </li>
                            @if(1 === $customFiscalYear)
                                <li>
                                    <a href="{{ route('reports.report.default',[$accountList, 'currentFiscalYearStart','currentFiscalYearEnd']) }}">{{ __('firefly.report_this_fiscal_year_quick') }}</a>
                                </li>
                            @endif
                            <li>
                                <a href="{{ route('reports.report.default',[$accountList, 'previousMonthStart','previousMonthEnd']) }}">{{ __('firefly.report_last_month_quick') }}</a>
                            </li>
                            <li>
                                <a href="{{ route('reports.report.default',[$accountList, $start->format('Ymd'),'currentMonthEnd']) }}">{{ __('firefly.report_all_time_quick') }}</a>
                            </li>
                        </ul>

                        <h4>{{ __('firefly.quick_link_audit_report') }}</h4>
                        <ul>
                            <li>
                                <a href="{{ route('reports.report.audit',[$accountList, 'currentMonthStart','currentMonthEnd']) }}">{{ __('firefly.report_this_month_quick') }}</a>
                            </li>
                            <li>
                                <a href="{{ route('reports.report.audit',[$accountList, 'currentYearStart','currentYearEnd']) }}">{{ __('firefly.report_this_year_quick') }}</a>
                            </li>
                            @if(1 === $customFiscalYear)
                                <li>
                                    <a href="{{ route('reports.report.audit',[$accountList, 'currentFiscalYearStart','currentFiscalYearEnd']) }}">{{ __('firefly.report_this_fiscal_year_quick') }}</a>
                                </li>
                            @endif
                            <li>
                                <a href="{{ route('reports.report.audit',[$accountList, $start->format('Ymd'),'currentMonthEnd']) }}">{{ __('firefly.report_all_time_quick') }}</a>
                            </li>
                        </ul>
                        <p>
                            <em>{{ __('firefly.reports_can_bookmark') }}</em>
                        </p>
                    @endif
                </div>
            </div>

        </div>
    </div>
    <div class="empty-high-block">&nbsp;</div>
@endsection

@section('styles')
@endsection

@section('scripts')
    @vite(['js/pages/reports/index.js'])
    <script nonce="{{ $JS_NONCE }}">
        var minDate = "{{ $start->format('Y-m-d') }}";
        var picker;
        var selectAllText = "{{ escape_for_js(trans('firefly.multi_select_select_all')) }}";
        var nonSelectedText = "{{ escape_for_js(trans('firefly.multi_select_no_selection')) }}";
        var nSelectedText = "{{ escape_for_js(trans('firefly.multi_select_n_selected')) }}";
        var allSelectedText = "{{ escape_for_js(trans('firefly.multi_select_all_selected')) }}";
        var filterPlaceholder = "{{ escape_for_js(trans('firefly.multi_select_filter_placeholder')) }}";
    </script>
    <script src="v1/js/ff/reports/all.js?v={{ $FF_BUILD_TIME }}" nonce="{{ $JS_NONCE }}"></script>
    <script src="v1/js/ff/reports/index.js?v={{ $FF_BUILD_TIME }}" nonce="{{ $JS_NONCE }}"></script>
@endsection
