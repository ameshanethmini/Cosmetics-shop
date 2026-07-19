<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class SettingsController extends Controller
{
    public function index()
    {
        $settings = [
            'app_name' => config('app.name'),
            'app_url' => config('app.url'),
            'app_env' => config('app.env'),
            'mail_from' => config('mail.from.address'),
            'mail_from_name' => config('mail.from.name'),
            'contact_email' => config('mail.contact_to', config('mail.from.address')),
            'sms_configured' => !empty(config('services.textlk.api_key')),
        ];
        return view('admin.settings.index', compact('settings'));
    }
}
