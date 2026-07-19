@extends('admin.layouts.app')

@section('title', 'Settings')
@section('page-title', 'Settings')

@section('content')
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3"><h5 class="mb-0 font-weight-bold"><i class="fas fa-cog text-primary mr-2"></i>Site Settings</h5></div>
    <div class="card-body">
        <p class="text-muted small mb-4">These values are read from your application config (e.g. <code>.env</code>). Edit <code>.env</code> and restart the app to change them.</p>
        <div class="table-responsive">
        <table class="table table-bordered mb-0">
            <tbody>
                <tr>
                    <th class="bg-light" style="width: 200px;">App Name</th>
                    <td>{{ $settings['app_name'] }}</td>
                </tr>
                <tr>
                    <th class="bg-light">App URL</th>
                    <td>{{ $settings['app_url'] }}</td>
                </tr>
                <tr>
                    <th class="bg-light">Environment</th>
                    <td><span class="badge badge-{{ $settings['app_env'] === 'production' ? 'success' : 'secondary' }}">{{ $settings['app_env'] }}</span></td>
                </tr>
                <tr>
                    <th class="bg-light">Mail From</th>
                    <td>{{ $settings['mail_from'] }} ({{ $settings['mail_from_name'] }})</td>
                </tr>
                <tr>
                    <th class="bg-light">Contact Form Recipient</th>
                    <td>{{ $settings['contact_email'] }} <small class="text-muted">(CONTACT_EMAIL or MAIL_FROM_ADDRESS)</small></td>
                </tr>
                <tr>
                    <th class="bg-light">SMS (Text.lk)</th>
                    <td>
                        @if($settings['sms_configured'])
                            <span class="badge badge-success">Configured</span>
                        @else
                            <span class="badge badge-warning">Not configured</span> <small class="text-muted">Set TEXTLK_API_KEY in .env</small>
                        @endif
                    </td>
                </tr>
            </tbody>
        </table>
        </div>
    </div>
</div>
@endsection
