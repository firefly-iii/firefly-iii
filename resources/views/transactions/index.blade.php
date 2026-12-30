@extends('layout.v3.session')
@section('content')
    <div x-data="index">
        {{-- upper show-all instruction --}}
        @if(is_countable($periods) && count($periods) > 0)
            <div class="row">
                {{-- for withdrawals, deposits and transfers --}}
                <div class="col-lg-4 col-md-6 col-sm-12 col-xs-12">
                    <div class="card mb-2">
                        <div class="card-header">
                            <h3 class="card-title">{{ __('firefly.categories') }}</h3>
                        </div>
                        <div class="card-body">
                            <canvas id="category_chart" class="medium-chart" height="250"></canvas>
                        </div>
                    </div>
                </div>
                {{-- only for withdrawals --}}
                @if('withdrawal' === $objectType)
                    <div class="col-lg-4 col-md-6 col-sm-12 col-xs-12">
                        <div class="card mb-2">
                            <div class="card-header">
                                <h3 class="card-title">{{ __('firefly.budgets') }}</h3>
                            </div>
                            <div class="card-body">
                                <canvas id="budget_chart" class="medium-chart" height="250"></canvas>
                            </div>
                        </div>
                    </div>
                @endif
                @if('withdrawal' !== $objectType)
                    <div class="col-lg-4 col-md-6 col-sm-12 col-xs-12">
                        <div class="card mb-2">
                            <div class="card-header with-border">
                                <h3 class="card-title">{{ __('firefly.all_source_accounts') }}</h3>
                            </div>
                            <div class="card-body">
                                <canvas id="source_chart" class="medium-chart" height="250"></canvas>
                            </div>
                        </div>
                    </div>
                @endif
                {{-- for all --}}
                <div class="col-lg-4 col-md-6 col-sm-12 col-xs-12">
                    <div class="card mb-2">
                        <div class="card-header with-border">
                            <h3 class="card-title">{{ __('firefly.all_destination_accounts') }}</h3>
                        </div>
                        <div class="card-body">
                            <canvas id="destination_chart" class="medium-chart" height="250"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="offset-lg-10 col-lg-2 offset-md-10 col-md-2 col-sm-12 col-xs-12">
                    <p class="small text-center"><a href="{{ route('transactions.index.all',[$objectType]) }}">{{ __('firefly.showEverything') }}</a></p>
                </div>
            </div>
        @endif

        {{-- JS powered journals --}}
        <div class="row">
            <div class="@if(is_countable($periods) && count($periods) > 0) col-lg-10 col-md-10 col-sm-12 @else col-lg-12 col-md-12 col-sm-12 @endif">
                {{-- default loading thing --}}
                <template x-if="enabledTransactions && true === loadingPage">
                    <div class="col-lg-12 text-center">
                        <div id="status-box" class="p-3 install-box-border">
                            <div class="spinner-border spinner-border-sm" role="status">
                                <span class="visually-hidden">{{ __('firefly.thinking') }}</span>
                            </div>
                        </div>
                    </div>
                </template>

                {{-- no transactions in this context TODO is this necessary or just a generic error? --}}
                <template x-if="enabledTransactions && false === loadingPage && 0 === count">
                    <div>
                        <x-empty-page :route="route('transactions.create',['all'])" type="transactions" object-type="default" />
                    </div>
                </template>
                <template x-if="enabledTransactions && false === loadingPage && 0 !== count">
                    <template x-for="(data, tableId) in groupedObjects" :key="tableId">
                    <div class="col-lg-12 col-md-12 col-sm-12 data-holder mb-2">
                        <div class="card mb-2 transactions-card" :id="'transactions-index-' + tableId" :data-group="tableId">
                        <x-elements.card-header-with-menu :cardTitle="$subTitle" :route="route('transactions.create', [$objectType])" :linkTitle="__('firefly.create_new_transaction')" />
                        <div class="card-body transactions-card p-0">
                            <!-- BODY HERE -->
                            "<span x-text="tableId"></span>"
                            <table :data-sort-identifier="tableId" class="table table-valign-middle table-sm table-hover sortable">
                                <thead>
                                <template x-if="sortableTable.totalPages[tableId] > 1">
                                    <tr>
                                        <th colspan="12">
                                            <x-elements.alpine.page-navigation />
                                        </th>
                                    </tr>
                                </template>
                                <tr>
                                    <th x-cloak x-show.important="visibleColumns.includes('icon')" class="w-5"><span class="title">icon</span></th>
                                    <th data-sort-column="description" data-filter-column="description"><span class="title">{{ trans('list.description') }}</span></th>
                                    <th data-sort-column="amount" x-cloak x-show.important="visibleColumns.includes('amount')" class="text-end w-5"><span class="title">{{ trans('list.amount') }}</span></th>
                                    @if(get_app_configuration('use_running_balance', true))
                                        <th data-sort-column="running_balance" x-cloak x-show.important="visibleColumns.includes('running_balance')" class="text-end w-5"><span class="title">{{ trans('list.running_balance') }}</span></th>
                                    @endif
                                    <th data-sort-column="date" x-cloak x-show.important="visibleColumns.includes('date')">{{ trans('list.date') }}</th>
                                    <th x-cloak x-show.important="visibleColumns.includes('time')">{{ trans('list.time') }}</th>
                                    <th data-sort-column="source_account" x-cloak x-show.important="visibleColumns.includes('source_account')">{{ trans('list.source_account') }}</th>
                                    <th data-sort-column="destination_account" x-cloak x-show.important="visibleColumns.includes('destination_account')">{{ trans('list.destination_account') }}</th>
                                    <th data-sort-column="category" x-cloak x-show.important="visibleColumns.includes('category')">{{ trans('list.category') }}</th>
                                    <th data-sort-column="budget" x-cloak x-show.important="visibleColumns.includes('budget')">{{ trans('list.budget') }}</th>
                                    <th data-sort-column="tags" x-cloak x-show.important="visibleColumns.includes('tags')">{{ trans('list.tags') }}</th>
                                    <th data-sort-column="attachments" x-cloak x-show.important="visibleColumns.includes('attachments')">{{ trans('list.attachments') }}</th>
                                    <th data-sort-column="notes" x-cloak x-show.important="visibleColumns.includes('notes')">{{ trans('list.notes') }}</th>
                                    <th class="d-xs-none">&nbsp;</th><!-- actions -->
                                    <th class="d-xs-none">&nbsp;</th><!-- checkbox -->
                                </tr>

                                </thead>
                                <tbody>
                                <template x-for="group in data.items" :key="group.id">
                                    <template x-for="transaction in group.transactions" :key="transaction.transaction_journal_id">
                                    <tr>
                                        <td>
                                        <template x-if="'withdrawal' === transaction.type">
                                            <span class="bi bi-arrow-left" title="{{ trans('firefly.Withdrawal') }}"></span>
                                        </template>

                                        <template x-if="'deposit' === transaction.type">
                                            <span class="bi bi-arrow-right" title="{{ trans('firefly.Deposit') }}"></span>
                                        </template>

                                        <template x-if="'transfer' === transaction.type">
                                            <span class="bi bi-arrow-left-right" title="{{ trans('firefly.Transfer') }}"></span>
                                        </template>

                                        <template x-if="'reconciliation' === transaction.type">
                                            <span class="bi bi-calculator" title="{{ trans('firefly.reconciliation_transaction') }}"></span>
                                        </template>

                                        <template x-if="'opening balance' === transaction.type">
                                            <span class="bi bi-star" title="{{ trans('firefly.Opening balance') }}"></span>
                                        </template>
                                        <template x-if="'liability credit' === transaction.type">
                                            <span class="bi bi-star" title="{{ trans('firefly.Liability credit') }}"></span>
                                        </template>

                                        </td>
                                        <td>
                                            <template x-if="transaction.reconciled">
                                                <span class="bi bi-check"></span>
                                            </template>
                                            <!-- TODO attachment count for icon -->
                                            <a :href="'./transactions/show/' + group.id" :title="transaction.description" x-text="transaction.description"></a>
                                        </td>
                                        <td x-cloak x-show.important="visibleColumns.includes('amount')" class="text-end">
                                            <template x-if="'withdrawal' === transaction.type">
                                                <span class="money-negative" x-text="formatMoney(transaction.amount_float*-1, transaction.currency_code)"></span>
                                            </template>
                                            <template x-if="'deposit' === transaction.type">
                                                <span class="money-positive" x-text="formatMoney(transaction.amount_float, transaction.currency_code)"></span>
                                            </template>
                                            <template x-if="'transfer' === transaction.type">
                                                <span class="money-transfer" x-text="transaction.amount"></span>
                                            </template>
                                        </td>
                                        @if(get_app_configuration('use_running_balance', true))
                                            <td x-cloak x-show.important="visibleColumns.includes('running_balance')" class="text-end">
                                                running
                                            </td>
                                        @endif
                                        <td x-cloak x-show.important="visibleColumns.includes('date')">
                                            <span x-text="formatDate(transaction.date, dateFormat, locale)"></span>
                                        </td>
                                        <td x-cloak x-show.important="visibleColumns.includes('time')">
                                            <span x-text="formatDate(transaction.date, timeFormat, locale)"></span>
                                        </td>
                                        <td x-cloak x-show.important="visibleColumns.includes('source_account')">
                                            <template x-if="'Cash account' === transaction.source.type">
                                                <span class="text-success">({{ __('firefly.cash') }})</span>
                                            </template>
                                            <template x-if="'Cash account' !== transaction.source.type">
                                                <a :href="'./accounts/show/' + transaction.source.id" x-text="transaction.source.name"></a>
                                            </template>
                                        </td>
                                        <td x-cloak x-show.important="visibleColumns.includes('destination_account')">
                                            <template x-if="'Cash account' === transaction.destination.type">
                                                <span class="text-success">({{ __('firefly.cash') }})</span>
                                            </template>
                                            <template x-if="'Cash account' !== transaction.destination.type">
                                                <a :href="'./accounts/show/' + transaction.destination.id" x-text="transaction.destination.name"></a>
                                            </template>
                                        </td>
                                        <td x-cloak x-show.important="visibleColumns.includes('category')">
                                            <template x-if="0 !== transaction.category.id">
                                                <a :href="'./categories/show/' + transaction.category.id" x-text="transaction.category.name"></a>
                                            </template>
                                        </td>
                                        <td x-cloak x-show.important="visibleColumns.includes('budget')">
                                            <template x-if="0 !== transaction.budget.id">
                                                <a :href="'./budgets/show/' + transaction.budget.id" x-text="transaction.budget.name"></a>
                                            </template>
                                        </td>
                                        <td x-cloak x-show.important="visibleColumns.includes('tags')">
                                            <template x-for="tag in transaction.tags" :key="tag">
                                                <span x-text="tag"></span>
                                            </template>
                                        </td>
                                        <td x-cloak x-show.important="visibleColumns.includes('attachments')">
                                            TODO
                                        </td>
                                        <td x-cloak x-show.important="visibleColumns.includes('notes')">
                                            <div x-text="transaction.notes"></div>
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" :id="'journal_menu_' + transaction.id" data-bs-toggle="dropdown" aria-expanded="false">{{ __('firefly.actions') }} <span class="caret"></span></button>
                                            <ul class="dropdown-menu" :aria-labelledby="'journal_menu_' + transaction.id">
                                                <li><a class="dropdown-item" :href="'./transactions/edit/' + group.id + '?_from={{ urlencode($FF3_FROM) }}'"><span class="bi bi-pencil"></span> {{ __('firefly.edit') }}</a></li>
                                                <template x-if="'Opening balance' !== transaction.type && 'Liability credit' !== transaction.type">
                                                    <li><a class="dropdown-item" :href="'./transactions/delete/' + group.id + '?_from={{ urlencode($FF3_FROM) }}'"><span class="text-danger bi bi-trash"></span> {{ __('firefly.delete') }}</a></li>
                                                </template>
                                                <template x-if="!(['Reconciliation', 'Opening balance', 'Liability credit'].includes(transaction.type))">
                                                    <li><a class="dropdown-item clone-transaction" data-from="{{ $FF3_FROM }}" href="#" :data-id="group.id"><span class="bi bi-copy"></span> {{ __('firefly.clone') }}</a></li>
                                                </template>
                                                <template x-if="!(['Reconciliation', 'Opening balance', 'Liability credit'].includes(transaction.type))">
                                                    <li><a class="dropdown-item clone-transaction-and-edit" data-from="{{ $FF3_FROM }}" href="#" :data-id="group.id"><span class="bi bi-copy"></span> {{ __('firefly.clone_and_edit') }}</a></li>
                                                </template>
                                                <template x-if="!(['Reconciliation', 'Opening balance', 'Liability credit'].includes(transaction.type))">
                                                    <li><a class="dropdown-item" :href="'./rules/create-from-journal/' + transaction.id"><span class="bi bi-shuffle"></span> {{ __('firefly.create_rule_from_transaction') }}</a></li>
                                                </template>
                                            </ul>
                                        </td>
                                        <td>
                                            checkbox
                                        </td>
                                    </tr>
                                    </template>
                                </template>
                                </tbody>
                                <tfoot>
                                <template x-if="sortableTable.totalPages[tableId] > 1">
                                    <tr>
                                        <th colspan="12">
                                            <x-elements.alpine.page-navigation />
                                        </th>
                                    </tr>
                                </template>
                                </tfoot>
                            </table>



                            {{--
                            <table class="table table-valign-middle table-sm table-hover sortable">
                                <thead>
                                <!-- TODO sortable table can handle multiple tables so just dump everything in "ungrouped" -->
                                <!--
                                <template x-if="sortableTable.totalPages.ungrouped > 1">
                                    <tr>
                                        <th colspan="3">
                                            <x-elements.alpine.page-navigation />
                                        </th>
                                    </tr>
                                </template>
                                -->

                                </thead>
                                <tbody>
                                <template x-for="group in transactionGroups.items" :key="group.id">
                                    <template x-for="transaction in group.transactions" :key="transaction.transaction_journal_id">
                                        <tr>
                                            <td x-cloak x-show.important="visibleColumns.includes('icon')">


                                        </tr>
                                    </template>
                                </template>
                                </tbody>
                            </table>
                            --}}
                        </div>
                        <div class="card-footer">
                            {{-- links for other views --}}
                            @if(is_countable($periods) && count($periods) > 0)
                                <p>
                                    <span class="bi bi-calendar"></span>
                                    <a href="{{ route('transactions.index.all', [$objectType]) }}">{{ __('firefly.show_all_no_filter') }}</a>
                                </p>
                            @else
                                <p>
                                    <span class="bi bi-calendar"></span>
                                    <a href="{{ route('transactions.index', [$objectType]) }}">{{ __('firefly.show_the_current_period_and_overview') }}</a>
                                </p>
                            @endif
                        </div>
                    </div>
                    </div>
                    </template>
                </template>

            </div>
        </div>

        {{-- list with journals --}}
        <div class="row">
            <div class="@if(is_countable($periods) && count($periods) > 0) col-lg-10 col-md-10 col-sm-12 @else col-lg-12 col-md-12 col-sm-12 @endif">
                <div class="card mb-2">
                    <x-elements.card-header-with-menu :cardTitle="$subTitle" :route="route('transactions.create', [$objectType])"
                                                      :linkTitle="__('firefly.create_new_transaction')" />
                    <div class="card-body p-0">
                        <x-lists.groups-large :groups="$groups" :account="null" :show-category="true" :show-budget="true" />
                    </div>
                    <div class="card-footer">
                        {{-- links for other views --}}
                        @if(is_countable($periods) && count($periods) > 0)
                            <p>
                                <span class="bi bi-calendar"></span>
                                <a href="{{ route('transactions.index.all', [$objectType]) }}">{{ __('firefly.show_all_no_filter') }}</a>
                            </p>
                        @else
                            <p>
                                <span class="bi bi-calendar"></span>
                                <a href="{{ route('transactions.index', [$objectType]) }}">{{ __('firefly.show_the_current_period_and_overview') }}</a>
                            </p>
                        @endif
                    </div>
                </div>
            </div>

            {{-- boxes with info --}}
            @if(is_countable($periods) && count($periods) > 0)
                <div class="col-lg-2 col-md-2 col-sm-12 col-xs-12">
                    <x-lists.periods :periods="$periods" />
                </div>
            @endif

        </div>

        {{-- lower show-all instruction  --}}
        @if(is_countable($periods) && count($periods) > 0)
            <div class="row">
                <div class="offset-lg-10 col-lg-2 offset-md-10 col-md-2 col-sm-12 col-xs-12">
                    <p class="small text-center"><a href="{{ route('transactions.index.all', [$objectType]) }}">{{ __('firefly.showEverything') }}</a></p>
                </div>
            </div>
        @endif
    </div>
@endsection
@section('scripts')
    @vite(['js/pages/transactions/index.js'])
    {{--  required for groups.twig --}}
    <script nonce="{{ $JS_NONCE }}">
        var showAll = @if(is_countable($periods) && count($periods) > 0) false;
        @else true @endif;
        var categoryChartUrl = '{{ route('chart.transactions.categories', [$objectType, $start->format('Y-m-d'), $end->format('Y-m-d')]) }}';
        var budgetChartUrl = '{{ route('chart.transactions.budgets', [$start->format('Y-m-d'), $end->format('Y-m-d')]) }}';
        var destinationChartUrl = '{{ route('chart.transactions.destinationAccounts', [$objectType, $start->format('Y-m-d'), $end->format('Y-m-d')]) }}';
        var sourceChartUrl = '{{ route('chart.transactions.sourceAccounts', [$objectType, $start->format('Y-m-d'), $end->format('Y-m-d')]) }}';

    </script>
    <script src="v1/js/lib/Chart.bundle.min.js?v={{ $FF_BUILD_TIME }}" nonce="{{ $JS_NONCE }}"></script>
    <script src="v1/js/lib/chartjs-plugin-annotation.min.js?v={{ $FF_BUILD_TIME }}" nonce="{{ $JS_NONCE }}"></script>
    <script src="v1/js/ff/charts.defaults.js?v={{ $FF_BUILD_TIME }}" nonce="{{ $JS_NONCE }}"></script>
    <script src="v1/js/ff/charts.js?v={{ $FF_BUILD_TIME }}" nonce="{{ $JS_NONCE }}"></script>

    <script src="v1/js/ff/transactions/index.js?v={{ $FF_BUILD_TIME }}" nonce="{{ $JS_NONCE }}"></script>

@endsection
