@extends('layout.v3.session')
@section('content')
    <div class="row" x-data="index">
        <template x-if="true === loadingPage">
            <div class="col-lg-12 text-center">
                <div id="status-box" class="p-3 install-box-border">
                    <div class="spinner-border spinner-border-sm" role="status">
                        <span class="visually-hidden">{{ __('firefly.thinking') }}</span>
                    </div>
                </div>
            </div>
        </template>
        <template x-if="false === loadingPage && 0 === count">
            <div>
                <x-empty-page :route="route('subscriptions.create')" type="subscriptions" object-type="default" />
            </div>
        </template>
        <template x-if="false === loadingPage && 0 !== count">
        <template x-for="(data, tableId) in groupedObjects" :key="tableId">
            <div class="col-lg-12 col-md-12 col-sm-12 data-holder mb-2">
                <div class="card subscriptions-card" :id="'subscription-index-' + tableId" :data-group="tableId">
                    <div class="card-header">
                        <div class="row">
                            <div class="col">
                                <template x-if="'ungrouped' === data.title">
                                    <h3 class="card-title" x-text="i18next.t('firefly.default_group_title_name')"></h3>
                                </template>
                                <template x-if="'ungrouped' !== data.title">
                                    <h3 class="card-title" x-text="data.title"></h3>
                                </template>
                            </div>
                            <div class="col text-end" role="group">
                                <div class="btn-group" role="group">
                                    <a :href="'{{ route('subscriptions.create') . '?_from=' . urlencode($FF3_FROM) }}&amp;object_group_id=' + data.object_group_id" class="btn btn-sm btn-outline-success">
                                        <span class="bi bi-plus-circle"></span> {{ __('firefly.create_new_subscription') }}
                                    </a>
                                </div>
                                <button type="button" class="btn btn-tool collapse-button" data-lte-toggle="card-collapse" aria-label="Collapse card">
                                    <em data-lte-icon="expand" class="bi bi-plus-lg"></em>
                                    <em data-lte-icon="collapse" class="bi bi-dash-lg"></em>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-0">
                        <table :data-sort-identifier="tableId" class="table table-valign-middle table-sm table-hover sortable">
                            <thead>
                            <template x-if="sortableTable.totalPages[tableId] > 1">
                                <tr>
                                    <th colspan="3">
                                        <x-elements.alpine.page-navigation />
                                    </th>
                                </tr>
                            </template>
                            <tr>
                                <th x-cloak x-show.important="visibleColumns.includes('order')" data-sort-column="order" class="w-5"><span class="title">&nbsp;</span></th>
                                <th data-sort-column="name" data-filter-column="name" class="w-40"><span class="title">{{ trans('list.name') }}</span></th>
                                <th x-cloak x-show.important="visibleColumns.includes('rules')" class="w-20 d-xl-table-cell d-none">{{ __('list.linked_to_rules') }}</span></th>
                                <th x-cloak x-show.important="visibleColumns.includes('amount')" data-sort-column="amount" class="w-5 text-end"><span class="title">{{ trans('list.matchingAmount') }}</span></th>
                                <th x-cloak x-show.important="visibleColumns.includes('last_paid_date')"  data-sort-column="last_paid_date" class="w-15"><span class="title">{{ trans('list.paid_current_period') }}</span></th>
                                <th x-cloak x-show.important="visibleColumns.includes('next_expected_match')" data-sort-column="next_expected_match" class="w-15"><span class="title">{{ trans('list.next_expected_match') }}</span></th>
                                <th x-cloak x-show.important="visibleColumns.includes('repeat_freq')" data-sort-column="repeat_freq" class="d-xl-table-cell d-none"><span class="title">{{ trans('list.repeat_freq') }}</span></th>
                                <th>&nbsp;</th>
                            </tr>
                            </thead>
                            <tbody>
                            <template x-for="subscription in data.items" :key="subscription.id">
                                <tr :data-id="subscription.id">
                                    <td x-show="visibleColumns.includes('order')">
                                        <template x-if="'asc' === sortableTable.sortDirections[tableId] && 'order' === sortableTable.sortColumns[tableId] && groupedObjects[tableId].items.length > 1">
                                            <span class="btn btn-outline-secondary btn-sm bi bi-list object-handle"></span>
                                        </template>
                                    </td>
                                    <td>
                                        <template x-if="false === subscription.active">
                                            <span class="bi bi-ban"></span>
                                        </template>
                                        <template x-if="true === loadingAttachments[subscription.id]">
                                            <span class="spinner-border spinner-border-sm" role="status">
                                                <span class="visually-hidden">{{ __('firefly.thinking') }}</span>
                                            </span>
                                        </template>
                                        <template x-if="attachments[subscription.id] > 0">
                                            <span class="bi bi-paperclip"></span>
                                        </template>

                                        <a :href="'./subscriptions/show/' + subscription.id" :title="subscription.name" x-text="subscription.name"></a>
                                        <em data-column="name" :data-id="subscription.id" class="edit-button bi bi-pencil"></em>

                                        <template x-if="subscription.expired_end_date">
                                                    <span class="text-danger">
                                                        <br>
                                                        <span x-text="i18next.t('firefly.bill_end_index_line_js', {date: subscription.end_date})"></span>
                                                    </span>
                                        </template>
                                        <template x-if="!subscription.expired_end_date && '' !== subscription.end_date">
                                            <span><br>
                                                <span x-text="i18next.t('firefly.bill_end_index_line_js', {date: subscription.end_date})"></span>
                                            </span>
                                        </template>

                                        <template x-if="subscription.expired_extension_date">
                                                    <span class="text-danger">
                                                        <br>
                                                        <span x-text="i18next.t('firefly.bill_extension_index_line_js', {date: subscription.extension_date})"></span>
                                                    </span>
                                        </template>
                                        <template x-if="!subscription.expired_extension_date && '' !== subscription.extension_date">
                                            <span><br>
                                                <span x-text="i18next.t('firefly.bill_extension_index_line_js', {date: subscription.extension_date})"></span>
                                            </span>
                                        </template>


                                        <form class="row row-cols-lg-auto g-3 align-items-center edit-form d-none">
                                            <div class="col-12">
                                                <input type="text" :data-original-value="subscription.name" :value="subscription.name" class="form-control-sm form-control" :placeholder="i18next.t('form.name')">
                                            </div>
                                            <div class="col-12">
                                                <div class="btn-group btn-group-sm">
                                                    <button :data-id="subscription.id" data-column="name" type="button" class="submit-data-button btn btn-sm btn-success"><em class="bi bi-check"></em></button>
                                                    <button data-column="name" :data-id="subscription.id" type="button" class="close-edit-button btn btn-sm btn-danger"><em class="bi bi-x"></em></button>
                                                </div>
                                            </div>
                                        </form>
                                    </td>
                                    <td x-show="visibleColumns.includes('rules')">
                                        <template x-if="true === loadingRules[subscription.id]">
                                            <span class="spinner-border spinner-border-sm" role="status">
                                                <span class="visually-hidden">{{ __('firefly.thinking') }}</span>
                                            </span>
                                        </template>
                                        <template x-if="rules[subscription.id].length > 0 && false === loadingRules[subscription.id]">
                                            <template x-for="rule in rules[subscription.id]" :key="rule.id">
                                                <span>
                                                    <a :href="'./rules/edit/' + rule.id" x-text="rule.attributes.title"></a><br>
                                                </span>
                                            </template>
                                        </template>
                                        <template x-if="0 === rules[subscription.id].length && false === loadingRules[subscription.id]">
                                            <span class="text-muted">{{ __('firefly.none_in_select_list') }}</span>
                                        </template>
                                    </td>
                                    <td x-show="visibleColumns.includes('amount')" class="text-end">
                                        <span class="mr-2 money-positive" :title="subscription.amount_min_formatted + ' -- ' + subscription.amount_max_formatted" x-text="subscription.amount_formatted"></span>
                                        <template x-if="null !== subscription.pc_amount_min">
                                            ~ <span class=" money-positive" :title="subscription.pc_amount_min_formatted + ' -- ' + subscription.pc_amount_max_formatted" x-text="subscription.pc_amount_formatted"></span>
                                        </template>
                                    </td>
                                    <td x-show="visibleColumns.includes('last_paid_date')">
                                        <template x-for="item in subscription.paid_dates" :key="item.id">
                                            <span>
                                                <span class="money-negative" x-text="item.amount_formatted"></span>
                                                <template x-if="null !== item.pc_amount">
                                                    <span>(~ <span class="money-negative" x-text="item.pc_amount_formatted"></span>)</span>
                                                </template>
                                                <template x-if="null !== item.foreign_amount">
                                                    <span>(~ <span class="money-negative" x-text="item.foreign_amount_formatted"></span>)</span>
                                                </template>
                                                <template x-if="null !== item.pc_foreign_amount">
                                                    <span>(~ <span class="money-negative" x-text="item.pc_foreign_amount_formatted"></span>)</span>
                                                </template>
                                                @
                                                <a :href="'./transactions/show/' + item.id">
                                                    <span x-text="item.date"></span><br>
                                                </a>
                                            </span>
                                        </template>
                                    </td>
                                    <td x-show="visibleColumns.includes('next_expected_match')">
                                        <template x-if="0 === subscription.pay_dates.length">
                                            <span class="text-muted">{{ __('firefly.not_expected_period') }}</span>
                                        </template>
                                        <template x-for="date in subscription.pay_dates" :key="date">
                                            <span>
                                            <span x-text="date"></span><br>
                                                </span>
                                        </template>
                                    </td>
                                    <td x-show="visibleColumns.includes('repeat_freq')">
                                        <span x-text="subscription.repeat_freq"></span>
                                        <template x-if="'' !== subscription.skip">
                                            <span>(<span x-text="subscription.skip"></span>)</span>
                                        </template>
                                    </td>
                                    <td class="text-end">
                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                                {{ __('firefly.actions') }}
                                            </button>
                                            <ul class="dropdown-menu">
                                                <li><a class="dropdown-item" :href="'./subscriptions/edit/' + subscription.id + '?_from={{ urlencode($FF3_FROM) }}'"><span class="bi bi-pencil"></span> {{ __('firefly.edit') }}</a></li>
                                                <li><a class="dropdown-item text-danger" :href="'./subscriptions/delete/' + subscription.id + '?_from={{ urlencode($FF3_FROM) }}'"><span class="bi bi-trash"></span> {{ __('firefly.delete') }}</a></li>
                                            </ul>
                                        </div>
                                    </td>
                                </tr>
                            </template>
                            </tbody>
                            <tfoot>
                            <template x-for="(entry, key) in totalSubscriptions[tableId]">
                                <template x-if="entry > 0">
                                <tr>
                                    <td x-cloak x-show.important="visibleColumns.includes('order')">&nbsp;</td>
                                    <td class="text-end">{{ __('firefly.sum') }} (<span x-text="key"></span>) ({{ __('firefly.active_bills_only') }})</td> <!-- name column -->
                                    <td x-cloak x-show.important="visibleColumns.includes('rules')">&nbsp;</td>
                                    <td x-cloak x-show.important="visibleColumns.includes('amount')" class="text-end"><span class="money-positive" x-text="formatMoney(entry, key)"></span></td>
                                    <td x-cloak x-show.important="visibleColumns.includes('last_paid_date')">&nbsp;</td>
                                    <td x-cloak x-show.important="visibleColumns.includes('next_expected_match')">&nbsp;</td>
                                    <td x-cloak x-show.important="visibleColumns.includes('repeat_freq')">&nbsp;</td>
                                    <td>&nbsp;</td>
                                </tr>
                                </template>
                            </template>
                            <template x-for="(entry, key) in totalExpectedSubscriptions[tableId]">
                                <template x-if="entry > 0">
                                    <tr>
                                        <td x-cloak x-show.important="visibleColumns.includes('order')">&nbsp;</td>
                                        <td class="text-end">{{ __('firefly.sum') }} (<span x-text="key"></span>) ({{ __('firefly.active_exp_bills_only') }})</td>
                                        <td x-cloak x-show.important="visibleColumns.includes('rules')">&nbsp;</td>
                                        <td x-cloak x-show.important="visibleColumns.includes('amount')" class="text-end"><span class="money-positive" x-text="formatMoney(entry, key)"></span></td>
                                        <td x-cloak x-show.important="visibleColumns.includes('last_paid_date')">&nbsp;</td>
                                        <td x-cloak x-show.important="visibleColumns.includes('next_expected_match')">&nbsp;</td>
                                        <td x-cloak x-show.important="visibleColumns.includes('repeat_freq')">&nbsp;</td>
                                        <td>&nbsp;</td>
                                    </tr>
                                </template>
                            </template>
                            <template x-if="sortableTable.totalPages[tableId] > 1">
                                <tr>
                                    <th colspan="3">
                                        <x-elements.alpine.page-navigation />
                                    </th>
                                </tr>
                            </template>
                            </tfoot>
                        </table>
                        <template x-if="sortableTable.totalPages.main > 1">
                            <x-elements.alpine.page-navigation sort-identifier="main"/>
                        </template>
                        <div class="card-footer">
                            <div class="col text-end">
                                <a :href="'{{ route('subscriptions.create') . '?_from=' . urlencode($FF3_FROM) }}&amp;object_group_id=' + data.object_group_id" class="btn btn-sm btn-outline-success">
                                    <span class="bi bi-plus-circle"></span> {{ __('firefly.create_new_subscription') }}
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </template>
        </template>

        <!-- wizard modal -->
        <div class="modal fade" tabindex="-1" role="dialog" id="wizard_modal">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">{{ __('firefly.advanced_options') }}</h4>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col">
                                <h5>{{ __('firefly.columns_to_show') }}</h5>

                                <template x-for="column in visibleColumnsAll" :key="column">
                                    <div class="form-check">
                                        <input :checked="columnVisible(column)" @change="changeColumnVisibility(column)" class="form-check-input" type="checkbox" :value="column" :id="'visible_column_' + column">
                                        <label class="form-check-label" :for="'visible_column_' + column">
                                            <span x-text="i18next.t('firefly.visible_column_' + column)"></span>
                                        </label>
                                    </div>
                                </template>
                            </div>
                        </div>


                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-primary" data-bs-dismiss="modal">{{ trans('firefly.close') }}</button>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
@section('scripts')
    @vite(['js/pages/subscriptions/index.js'])
@endsection
