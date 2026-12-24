@extends('layout.v3.session')
@section('content')
    <!-- TODO internals modal voor pagina settings -->
    <!-- TODO wizard modal voor weet ik veel -->
    <x-dashboard.boxes :start="$start" :end="$end"/>

    <div class="row" x-data="index">
        <div class="col-lg-8 col-md-12 col-sm-12">
            <!--ACCOUNTS -->
            <template x-if="false !== dashboard_account_chart">

            <div class="card mb-2 card-outline">
                <div class="card-header">
                    <div class="card-title"><a href="{{ route('accounts.index',['asset']) }}"
                                               title="{{ __('firefly.yourAccounts') }}">{{ __('firefly.yourAccounts') }}</a>
                    </div>
                </div>
                <div class="card-body">
                    <div>
                        <canvas id="accounts-chart" class="wide-chart" height="400" width="100%"></canvas>
                    </div>
                </div>
                <div class="d-print-none card-footer text-end">
                    <a href="{{ route('accounts.index',['asset']) }}" class="btn btn-primary btn-sm"><span
                            class="bi bi-cash"></span> {{ __('firefly.go_to_asset_accounts') }}</a>
                </div>
            </div>
            </template>

            <!-- SANKEY -->
            <template  x-if="false !== dashboard_sankey_chart">
            <div class="card mb-2 card-outline">
                <div class="card-header">
                    <div class="card-title">{{ __('firefly.in_out_period') }} <small>({{ __('firefly.experimental') }})</small>
                    </div>
                </div>
                <div class="card-body">
                    <div>
                        <canvas id="sankey-chart"></canvas>
                    </div>
                </div>
            </div>
            </template>

            <!--BUDGETS -->
            <template  x-if="false !== dashboard_budget_chart">
            <div class="card mb-2 card-outline">
                <div class="card-header ">
                    <div class="card-title"><a href="{{ route('budgets.index') }}"
                                               title="{{ __('firefly.budgetsAndSpending') }}">{{ __('firefly.budgetsAndSpending') }}</a>
                    </div>
                </div>
                <div class="card-body">
                    <div>
                        <canvas id="budgets-chart" class="wide-chart" height="400" width="100%"></canvas>
                    </div>
                    <!--
                    <div>
                        <canvas id="budgets-two-chart" class="wide-chart" height="400" width="100%"></canvas>
                    </div>
                    -->
                </div>
                <div class="card-footer text-end d-print-none">
                    <a href="{{ route('budgets.index') }}" class="btn btn-primary btn-sm">
                        <span class="bi bi-pie-chart"></span>
                        <span>{{ __('firefly.go_to_budgets') }}</span>
                    </a>
                </div>
            </div>
            </template>
            <!-- CATEGORIES NEW -->
            <template x-if="false !== dashboard_category_chart">

                <div class="card mb-2 card-outline">
                    <div class="card-header">
                        <div class="card-title"><a href="{{ route('categories.index') }}"
                                                   title="{{ __('firefly.categories') }}">{{ __('firefly.categories') }}</a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div>
                            <canvas id="cat-new-chart" class="wide-chart" height="400" width="100%"></canvas>
                        </div>
                    </div>
                    <div class="card-footer text-end d-print-none">
                        <a href="{{ route('categories.index') }}" class="btn btn-primary btn-sm">
                            <span class="bi bi-bookmark"></span>
                            <span>{{ __('firefly.go_to_categories') }}</span>
                        </a>
                    </div>
                </div>
            </template>
            <!--CATEGORIES -->
            <div class="card mb-2 card-outline">
                <div class="card-header">
                    <div class="card-title"><a href="{{ route('categories.index') }}"
                                               title="{{ __('firefly.categories') }}">{{ __('firefly.categories') }}</a>
                    </div>

                </div>
                <div class="card-body">
                    <canvas id="categories-chart" class="wide-chart" height="400" width="100%"></canvas>
                </div>
                <div class="card-footer text-end d-print-none">
                    <a href="{{ route('categories.index') }}" class="btn btn-primary btn-sm">
                        <span class="bi bi-bookmark"></span>
                        <span>{{ __('firefly.go_to_categories') }}</span>
                    </a>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-12 col-sm-12" id="all_transactions">
            <!--TRANSACTIONS -->
            @foreach($transactions as $data)
                <div class="card card-outline mb-2">
                    <div class="card-header">
                        <div class="card-title"><a
                                href="{{ route('accounts.show', [$data['account']->id]) }}">{{ $data['account']->name }}</a>
                        </div>
                    </div>
                    @if(count($data['transactions']) > 0)
                        <div class="card-body p-0">
                            <x-lists.groups-tiny :account="$data['account']" :transactions="$data['transactions']"/>
                        </div>
                    @endif
                    @if(0 === count($data['transactions']))
                        <div class="card-body">
                            <p>
                                <em>
                                    {{ __('firefly.no_transactions_account', ['name' => $data['account']['name']]) }}
                                </em>
                            </p>

                        </div>
                    @endif
                    <div class="card-footer d-print-none">
                        <div class="row">
                            <div class="col-6">
                                <button type="button" class="btn btn-primary btn-sm dropdown-toggle"
                                        data-bs-toggle="dropdown"
                                        aria-expanded="false">{{ __('firefly.sidebar_frontpage_create') }}</button>
                                <ul class="dropdown-menu">
                                    <li>
                                        <a class="dropdown-item"
                                           href="{{ route('transactions.create', ['withdrawal']) }}?source={{ $data['account']['id'] }}&_from={{ urlencode($FF3_FROM) }}">{{ __('firefly.create_new_withdrawal') }}</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item"
                                           href="{{ route('transactions.create', ['deposit']) }}?destination={{ $data['account']['id'] }}&_from={{ urlencode($FF3_FROM) }}">{{ __('firefly.create_new_deposit') }}</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item"
                                           href="{{ route('transactions.create', ['transfer']) }}?source={{ $data['account']['id'] }}&_from={{ urlencode($FF3_FROM) }}">{{ __('firefly.create_new_transfer') }}</a>
                                    </li>
                                </ul>
                            </div>
                            <div class="col-6 text-end">
                                <button type="button" class="btn btn-primary btn-sm dropdown-toggle"
                                        data-bs-toggle="dropdown" aria-expanded="false">
                                    {{ account_balance($data['account']) }}
                                </button>
                                <ul class="dropdown-menu">
                                    <li>
                                        <a class="dropdown-item"
                                           href="{{ route('accounts.show', [$data['account']['id']]) }}">{{ __('firefly.show') }}</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item"
                                           href="{{ route('accounts.reconcile', [$data['account']['id']]) }}">{{ __('firefly.reconcile') }}</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item"
                                           href="{{ route('accounts.edit', [$data['account']['id']]) }}?_from={{ urlencode($FF3_FROM) }}">{{ __('firefly.edit') }}</a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item"
                                           href="{{ route('accounts.delete', [$data['account']['id']]) }}">{{ __('firefly.delete') }}</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach

            @if($billCount > 0)
                <!--BILLS -->
                <div class="card mb-2">
                    <div class="card-header">
                        <div class="card-title"><a href="{{ route('subscriptions.index') }}"
                                                   title="{{ __('firefly.bills') }}">{{ __('firefly.bills') }}</a></div>

                    </div>
                    <div class="card-body">
                        <div class="center-chart">
                            <canvas id="bills-chart" class="low-chart" height="200"></canvas>
                        </div>
                    </div>
                    <div class="card-footer text-end d-print-none">
                        <a href="{{ route('bills.index') }}" class="btn  btn-primary btn-sm"><span
                                class="bi bi-calendar"></span> {{ __('firefly.go_to_bills') }}</a>
                    </div>
                </div>
            @endif

            <!--box for piggy bank data (JSON) -->
            <template  x-if="false !== dashboard_piggy_banks">
            <div id="piggy_bank_overview">
                <div class="card mb-4">
                    <div class="card-header">
                        <div class="card-title"><a href="{{ route('piggy-banks.index') }}"
                                                   title="{{ __('firefly.go_to_piggies') }}">{{ __('firefly.piggyBanks') }}</a>
                        </div>
                    </div>
                    <div class="card-body">
                        <template x-if="loadingPiggyBanks">
                            <div class="text-center">
                                <div class="spinner-border spinner-border-sm" role="status">
                                    <span class="visually-hidden">{{ __('firefly.thinking') }}</span>
                                </div>
                            </div>
                        </template>
                        <template x-if="!loadingPiggyBanks && piggyBanks.length === 0">
                            <p><em>{{ __('firefly.no_piggies_intro_default') }}</em></p>
                        </template>
                        <template x-for="group in piggyBanks" :key="group.id">
                            <div class="mb-2">
                                <div class="d-flex justify-content-between">
                                    <h5 x-text="group.title"></h5>
                                </div>
                                <div>
                                    <template x-for="piggyBank in group.items" :key="piggyBank.id">
                                    <div>
                                        <a :href="'./piggy-banks/show/' + piggyBank.id" :title="piggyBank.name"><strong
                                                x-text="piggyBank.name"></strong></a><br>
                                        <div class="progress">
                                            <div class="progress-bar progress-bar-striped" role="progressbar"
                                                 :class="'w-'+piggyBank.percentage" :aria-valuenow="piggyBank.percentage"
                                                 aria-valuemin="0" aria-valuemax="100">
                                                <template x-if="piggyBank.percentage > 50">
                                                    <span x-text="piggyBank.amount"></span>
                                                </template>
                                            </div>
                                            <template x-if="piggyBank.percentage <= 50">
                                        <span>&nbsp;
                                            <span class="ml-1" x-text="piggyBank.amount"></span>
                                        </span>
                                            </template>
                                        </div>
                                    </div>
                                    </template>
                                </div>
                            </div>
                        </template>
                    </div>
                    <div class="card-footer text-end d-print-none">
                        <a href="{{ route('piggy-banks.index') }}" title="{{ __('firefly.go_to_piggies') }}"
                           class="btn btn-primary btn-sm"><span
                                class="bi bi-piggy-bank"></span> {{ __('firefly.go_to_piggies') }}</a>
                    </div>
                </div>
            </div>
            </template>
        </div>

        <div class="modal fade" tabindex="-1" role="dialog" id="wizard_modal">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">{{ __('firefly.advanced_options') }}</h4>
                    </div>
                    <div class="modal-body">


                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" x-model="dashboard_account_chart" :checked="dashboard_account_chart" id="dashboard_account_chart">
                            <label class="form-check-label" for="dashboard_account_chart">
                                {{ __('firefly.dashboard_account_chart') }}
                            </label>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" x-model="dashboard_budget_chart" :checked="dashboard_budget_chart" id="dashboard_budget_chart">
                            <label class="form-check-label" for="dashboard_budget_chart">
                                {{ __('firefly.dashboard_budget_chart') }}
                            </label>
                        </div>

                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" x-model="dashboard_sankey_chart" :checked="dashboard_sankey_chart" id="dashboard_sankey_chart">
                            <label class="form-check-label" for="dashboard_sankey_chart">
                                {{ __('firefly.dashboard_sankey_chart') }}
                            </label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" x-model="dashboard_piggy_banks" :checked="dashboard_piggy_banks" id="dashboard_piggy_banks">
                            <label class="form-check-label" for="dashboard_piggy_banks">
                                {{ __('firefly.dashboard_piggy_banks') }}
                            </label>
                        </div>

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-primary" data-bs-dismiss="modal">{{ trans('firefly.close') }}</button>
                    </div>
                </div>
            </div>
        </div>
        <!--
        <div class="modal fade" tabindex="-1" role="dialog" id="wizard_modal">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">{{ __('firefly.advanced_options') }}</h4>
                    </div>
                    <div class="modal-body"><em>{{__('firefly.here_be_dragons')}}</em></div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-primary" data-bs-dismiss="modal">{{ trans('firefly.close') }}</button>
                    </div>
                </div>
            </div>
        </div>
        -->
    </div>
    <div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12">
            <!--EXPENSE ACCOUNTS -->
            <div class="card mb-2">
                <div class="card-header">
                    <div class="card-title"><a href="{{ route('accounts.index',['expense']) }}"
                                               title="{{ __('firefly.expense_accounts') }}">{{ __('firefly.expense_accounts') }}</a>
                    </div>
                </div>
                <div class="card-body">
                    <canvas id="expense-accounts-chart" class="wide-chart" height="400"
                            width="100%"></canvas>
                </div>
                <div class="card-footer text-end d-print-none">
                    <a href="{{ route('accounts.index', ['expense']) }}" class="btn btn-primary btn-sm"><span
                            class="bi bi-cart"></span> {{ __('firefly.go_to_expense_accounts') }}</a>
                </div>
            </div>
            <!--OPTIONAL REVENUE ACCOUNTS -->
            <div class="card mb-2">
                <div class="card-header">
                    <div class="card-title"><a href="{{ route('accounts.index',['revenue']) }}"
                                               title="{{ __('firefly.revenue_accounts') }}">{{ __('firefly.revenue_accounts') }}</a>
                    </div>

                </div>
                <div class="card-body">
                    <canvas id="revenue-accounts-chart" class="wide-chart" height="400"
                            width="100%"></canvas>
                </div>
                <div class="card-footer text-end d-print-none">
                    <a href="{{ route('accounts.index', ['revenue']) }}" class="btn btn-primary btn-sm"><span
                            class="bi bi-box-arrow-down"></span> {{ __('firefly.go_to_revenue_accounts') }}</a>
                </div>
            </div>
        </div>
    </div>

@endsection
@section('scripts')
    @vite(['js/pages/dashboard/dashboard.js'])

     <script nonce="{{ $JS_NONCE }}">
        var lineColor = 'red';
        var lineTextColor = '#000';
        if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
            lineColor = '#a00';
            lineTextColor = '#bec5cb';
        }
        var billCount = {{ $billCount }};
        var accountRevenueUrl = '{{ route('chart.account.revenue') }}';
        var accountExpenseUrl = '{{ route('chart.account.expense') }}';
    </script>

     <script src="v1/js/lib/Chart.bundle.min.js?v={{ $FF_BUILD_TIME }}"
            nonce="{{ $JS_NONCE }}"></script>
     <script src="v1/js/lib/chartjs-plugin-annotation.min.js?v={{ $FF_BUILD_TIME }}"
            nonce="{{ $JS_NONCE }}"></script>
     <script src="v1/js/ff/charts.defaults.js?v={{ $FF_BUILD_TIME }}"
            nonce="{{ $JS_NONCE }}"></script>
     <script src="v1/js/ff/charts.js?v={{ $FF_BUILD_TIME }}" nonce="{{ $JS_NONCE }}"></script>
     <script src="v1/js/ff/index.js?v={{ $FF_BUILD_TIME }}" nonce="{{ $JS_NONCE }}"></script>

@endsection
