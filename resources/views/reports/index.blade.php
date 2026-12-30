@extends('layout.v3.session')
@section('content')
    <div class="row" x-data="index">
        <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
            <form action="{{ route('reports.index.post') }}" method="post" @submit="submitForm()">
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
                                        <select x-model="accounts" multiple name="accounts[]" class="form-select">
                                            <template x-for="group in userAccounts" :key="group.id">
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
                                <input type="date" x-model="start" :value="start" class="form-control" name="start" />
                            </div>
                            <div class="col-sm-1">
                                &nbsp;
                            </div>
                            <div class="col-sm-4">
                                <input type="date" x-model="end" :value="end" class="form-control" name="end" />
                            </div>
                        </div>
                        <div class="row mb-2">
                            <label for="__none__" class="col-sm-3 col-form-label">{{ __('firefly.report_preset_ranges') }}</label>

                            <div class="col-sm-9">
                                <template x-if="loadingDates">
                                    <div class="text-center">
                                        <div class="spinner-border spinner-border-sm" role="status">
                                            <span class="visually-hidden">{{ __('firefly.thinking') }}</span>
                                        </div>
                                    </div>
                                </template>
                                <template x-for="(data, year) in dateMoments" :key="year">
                                    <div>
                                        <a href="#"
                                           class="date-select" :data-start="data.start" :data-end="data.end" x-text="year"></a>
                                        (<template x-for="(quarter, key) in data.quarters" :key="key"><span><a href="#" class="date-select"
                                                                                                              :data-start="quarter.start"
                                                                                                              :data-end="quarter.end"
                                                                                                              x-text="quarter.title"></a><span
                                                    x-show="key !== 'Q4'">, </span></span></template>
                                        )
                                        <br />
                                        <ul class="list-inline">
                                            <template x-for="(month, secondKey) in data.months" :key="secondKey">
                                                <li class="list-inline-item">
                                                    <a href="#" class="date-select" :data-start="month.start" :data-end="month.end" x-text="month.title"></a>
                                                </li>
                                            </template>
                                        </ul>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card mb-2" id="extra-options-box">
                    <div class="card-header">
                        <h3 class="card-title">{{ __('firefly.reports_extra_options') }}</h3>
                    </div>
                    <div class="card-body" id="extra-options">
                        {{-- extra options loading indicator. --}}
                        <template x-if="loadingExtras">
                            <div class="overlay text-center m-2">
                                <div class="spinner-border spinner-border-sm" role="status">
                                    <span class="visually-hidden">{{ __('firefly.thinking') }}</span>
                                </div>
                            </div>
                        </template>
                        <template x-if="!loadingExtras && ('default' === reportType || 'audit' === reportType)">
                            <p>
                                <em>{{ __('firefly.report_has_no_extra_options') }}</em>
                            </p>
                        </template>
                        <template x-if="!loadingExtras && 'budget' === reportType">
                            <div class="row">
                                <label for="inputBudgets" class="col-sm-3 col-form-label">{{ __('firefly.select_budget') }}</label>
                                <div class="col-sm-9">
                                    <combo-box search="fuzzy" placeholder="{{ __('firefly.budget') }}">
                                        <select x-model="budgets" id="inputBudgets" name="budget[]" multiple="multiple" class="form-select">
                                            <template x-for="group in userBudgets" :key="group.id">
                                                <optgroup :label="group.title">
                                                    <template x-for="budget in group.items" :key="budget.id">
                                                        <option :value="budget.id" :label="budget.name" x-text="budget.name"></option>
                                                    </template>
                                                </optgroup>
                                            </template>
                                        </select>
                                    </combo-box>
                                </div>
                            </div>
                        </template>
                        <template x-if="!loadingExtras && 'category' === reportType">
                            <div class="row">
                                <label for="inputCategories" class="col-sm-3 col-form-label">{{ __('firefly.select_category') }}</label>
                                <div class="col-sm-9">
                                    <combo-box search="fuzzy" placeholder="{{ __('firefly.category') }}">
                                        <select x-model="categories" id="inputCategories" name="category[]" multiple="multiple" class="form-select">
                                            <template x-for="group in userCategories" :key="group.id">
                                                <optgroup :label="group.title">
                                                    <template x-for="category in group.items" :key="category.id">
                                                        <option :value="category.id" :label="category.name" x-text="category.name"></option>
                                                    </template>
                                                </optgroup>
                                            </template>
                                        </select>
                                    </combo-box>
                                </div>
                            </div>
                        </template>
                        <template x-if="!loadingExtras && 'tag' === reportType">
                            <div class="row">
                                <label for="inputTags" class="col-sm-3 col-form-label">{{ __('firefly.select_tag') }}</label>
                                <div class="col-sm-9">
                                    <combo-box search="fuzzy" placeholder="{{ __('firefly.tag') }}">
                                        <select x-model="tags" id="inputTags" name="tag[]" multiple="multiple" class="form-select">
                                            <template x-for="group in userTags" :key="group.id">
                                                <optgroup :label="group.title">
                                                    <template x-for="tag in group.items" :key="tag.id">
                                                        <option :value="tag.id" :label="tag.tag" x-text="tag.tag"></option>
                                                    </template>
                                                </optgroup>
                                            </template>
                                        </select>
                                    </combo-box>
                                </div>
                            </div>
                        </template>
                        <template x-if="!loadingExtras && 'double' === reportType">
                            <div class="row">
                                <label for="inputDouble" class="col-sm-3 col-form-label">{{ __('firefly.select_expense_revenue') }}</label>
                                <div class="col-sm-9">
                                    <combo-box search="fuzzy" placeholder="{{ __('firefly.account') }}">
                                        <select x-model="doubleAccounts" id="inputDouble" name="double_accounts[]" multiple="multiple" class="form-select">
                                            <template x-for="account in userDoubleAccounts" :key="account.id">
                                                <option :value="account.id" :label="account.label" x-text="account.label"></option>
                                            </template>
                                        </select>
                                    </combo-box>
                                </div>
                            </div>
                        </template>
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
                    <p>
                        {{ __('firefly.quick_link_examples') }}
                    </p>
                    <h4>{{ __('firefly.quick_link_default_report') }}</h4>
                    <template x-if="loadingDates">
                        <div class="overlay text-center m-2">
                            <div class="spinner-border spinner-border-sm" role="status">
                                <span class="visually-hidden">{{ __('firefly.thinking') }}</span>
                            </div>
                        </div>
                    </template>
                    <template x-if="!loadingDates">
                        <ul>
                            <li>
                                <a href="{{ route('reports.report.default',['allAssetAccounts', 'currentMonthStart','currentMonthEnd']) }}">{{ __('firefly.report_this_month_quick') }}</a>
                            </li>
                            <li>
                                <a href="{{ route('reports.report.default',['allAssetAccounts', 'currentYearStart','currentYearEnd']) }}">{{ __('firefly.report_this_year_quick') }}</a>
                            </li>
                            <li>
                                <a href="{{ route('reports.report.default',['allAssetAccounts', 'previousMonthStart','previousMonthEnd']) }}">{{ __('firefly.report_last_month_quick') }}</a>
                            </li>
                            <li>
                                <a :href="'./reports/default/allAssetAccounts/'+formatDate(firstDate, 'yyyyMMdd') + '/currentMonthEnd'">{{ __('firefly.report_all_time_quick') }}</a>
                            </li>
                        </ul>
                    </template>

                    <h4>{{ __('firefly.quick_link_audit_report') }}</h4>
                    <template x-if="loadingDates">
                        <div class="overlay text-center m-2">
                            <div class="spinner-border spinner-border-sm" role="status">
                                <span class="visually-hidden">{{ __('firefly.thinking') }}</span>
                            </div>
                        </div>
                    </template>
                    <template x-if="!loadingDates">
                        <ul>
                            <li>
                                <a href="{{ route('reports.report.audit',['allAssetAccounts', 'currentMonthStart','currentMonthEnd']) }}">{{ __('firefly.report_this_month_quick') }}</a>
                            </li>
                            <li>
                                <a href="{{ route('reports.report.audit',['allAssetAccounts', 'currentYearStart','currentYearEnd']) }}">{{ __('firefly.report_this_year_quick') }}</a>
                            </li>
                            <li>
                                <a :href="'./reports/audit/allAssetAccounts/'+ formatDate(firstDate, 'yyyyMMdd') +'/currentMonthEnd'">{{ __('firefly.report_all_time_quick') }}</a>
                            </li>
                        </ul>
                    </template>
                    <p>
                        <em>{{ __('firefly.reports_can_bookmark') }}</em>
                    </p>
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
@endsection
