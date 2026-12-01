@extends('layout.v3.session')
@section('content')
    <div x-data="index">
        <template x-if="error_message !== ''">
            <div class="row">
                <div class="col-lg-12">
                    <div class="alert alert-danger alert-dismissible" role="alert">
                        <strong>{{ __("firefly.flash_error") }}</strong> <span x-text="error_message"></span>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="{{ __('firefly.close') }}"></button>
                    </div>
                </div>
            </div>
        </template>

        <template x-if="success_message !== ''">
            <div class="row">
                <div class="col-lg-12">
                    <div class="alert alert-success alert-dismissible" role="alert">
                        <strong>{{ __("firefly.flash_success") }}</strong> <span x-text="success_message"></span>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="{{ __('firefly.close') }}"></button>
                    </div>
                </div>
            </div>
        </template>

        <div class="row mt-1">
            {{-- layout settings column A --}}
            <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                <div class="card mb-2">
                    <div class="card-header">
                        <h3 class="card-title">{{ __('firefly.available_channels_title') }}</h3>
                    </div>
                    <div class="card-body">
                        <p>
                            {{ __('firefly.available_channels_expl') }}
                        </p>
                        <template x-if="true === loadingChannels">
                            <div class="text-center">
                                <div class="spinner-border spinner-border-sm" role="status">
                                    <span class="visually-hidden">{{ __('firefly.thinking') }}</span>
                                </div>
                            </div>
                        </template>
                        <template x-if="false === loadingChannels">
                            <ul>
                                <template x-for="(channel, name) in channels" :key="name">">
                                    <li>
                                        <template x-if="channel.enabled">
                                            <span>☑️ </span>
                                        </template>
                                        <template x-if="!channel.enabled">
                                            <span>⚠️ </span>
                                        </template>
                                        <span x-text="i18next.t('firefly.notification_channel_name_' + name)"></span>
                                        <template x-if="0 === channel.ui_configurable">
                                            <span>({{ __('firefly.configure_channel_in_env') }})</span>
                                        </template>
                                        <template x-if="!channel.enabled">
                                            <span>({{ __('firefly.channel_not_available') }})</span>
                                        </template>
                                    </li>
                                </template>
                            </ul>
                        </template>
                    </div>
                    <div class="card-footer">
                        <template x-if="false === loadingChannels">
                            <div class="btn-group btn-group-sm">
                            <template x-for="(channel, name) in channels" :key="name">">
                                <template x-if="channel.enabled">
                                    <button @click="testChannel" type="button" class="btn btn-primary test-channel" :data-channel="name">
                                        <span x-text="i18next.t('firefly.test_notification_channel_name_' + name)"></span>
                                    </button>
                                </template>
                            </template>
                            </div>
                        </template>
                    </div>
                </div>
                <div class="card mb-2">
                    <div class="card-header">
                        <h3 class="card-title">{{ __('firefly.preferences_notifications') }}</h3>
                    </div>
                    <div class="card-body">
                        <p>{{ __('firefly.pref_notifications_help') }}</p>
                        <template x-if="true === loadingNotifications">
                            <div class="text-center">
                                <div class="spinner-border spinner-border-sm" role="status">
                                    <span class="visually-hidden">{{ __('firefly.thinking') }}</span>
                                </div>
                            </div>
                        </template>
                        <template x-if="false === loadingChannels">
                            <template x-for="notification in notifications" :key="notification.key">
                                <div class="form-group">
                                    <div class="col-sm-10">
                                        <div class="checkbox">
                                            <label>
                                                <template x-if="!notification.configurable">
                                                    <input readonly disabled type="checkbox" checked value="1">
                                                </template>
                                                <template x-if="notification.configurable">
                                                    <input x-model="notification.enabled" type="checkbox" :name="'notification_' + notification.key"
                                                           :data-notification="notification.key">
                                                </template>
                                                <span x-text="i18next.t('firefly.pref_notification_' + notification.key)"></span>
                                            </label>
                                            <span class="text-success invisible is-saved" :data-item="notification.key"><em class="bi bi-floppy"></em></span>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </template>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                <div class="card mb-2">
                    <div class="card-header">
                        <h3 class="card-title">{{ __('firefly.pref_notifications_settings') }}</h3>
                    </div>
                    <div class="card-body">
                        <p>{{ __('firefly.pref_notifications_settings_help') }}</p>

                        <div class="row mb-2" id="slack_webhook_url_holder">
                            <div class="input-group has-validation">
                                <label for="ffInput_slack_webhook_url"
                                       class="col-sm-3 col-form-label has-validation">{{ __('firefly.slack_url_label') }}</label>
                                <div class="col-sm-9">
                                    <div class="input-group">
                                        <input :disabled="loading_slack_webhook_url" class="form-control" type="url" name="slack_webhook_url"
                                               id="ffInput_slack_webhook_url" x-model.change="slack_webhook_url" autocomplete="off" spellcheck="false"
                                               placeholder="{{__('firefly.slack_url_label')}}" />
                                        <span class="input-group-text">
                                        <span class="invisible text-success is-saved" data-item="slack_webhook_url"><em class="bi bi-floppy"></em></span>
                                    </span>
                                    </div>
                                    <p class="form-text">{{ __('firefly.slack_discord_double') }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-2" id="pushover_app_token_holder">
                            <div class="input-group has-validation">
                                <label for="ffInput_pushover_app_token"
                                       class="col-sm-3 col-form-label has-validation">{{ __('form.pushover_app_token') }}</label>
                                <div class="col-sm-9">
                                    <div class="input-group">
                                        <input :disabled="loading_pushover_app_token" class="form-control" type="text" name="pushover_app_token"
                                               id="ffInput_pushover_app_token" autocomplete="off" x-model.change="pushover_app_token" spellcheck="false"
                                               placeholder="{{ __('form.pushover_app_token') }}">
                                        <span class="input-group-text">
                                        <span class="invisible text-success is-saved" data-item="pushover_app_token"><em class="bi bi-floppy"></em></span>
                                    </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-2" id="pushover_user_token_holder">
                            <div class="input-group has-validation">
                                <label for="ffInput_pushover_user_token"
                                       class="col-sm-3 col-form-label has-validation">{{ __('form.pushover_user_token') }}</label>
                                <div class="col-sm-9">
                                    <div class="input-group">
                                        <input :disabled="loading_pushover_user_token" class="form-control" type="text" name="pushover_user_token"
                                               id="ffInput_pushover_user_token" autocomplete="off" x-model.change="pushover_user_token" spellcheck="false"
                                               placeholder="{{ __('form.pushover_user_token') }}">
                                        <span class="input-group-text">
                                        <span class="invisible text-success is-saved" data-item="pushover_user_token"><em class="bi bi-floppy"></em></span>
                                    </span>
                                    </div>
                                </div>

                            </div>
                        </div>


                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    @vite(['js/pages/preferences/notifications.js'])
@endsection
