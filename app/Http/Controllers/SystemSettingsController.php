<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SystemSettingsController extends Controller
{
    private const SETTINGS = [
        'school_name' => 'school',
        'school_address' => 'school',
        'school_phone' => 'school',
        'school_email' => 'school',
        'academic_year' => 'academic',
        'semester' => 'academic',
        'sms_enabled' => 'sms',
    ];

    public function index(): View
    {
        $settings = Setting::query()
            ->whereIn('key', array_keys(self::SETTINGS))
            ->pluck('value', 'key')
            ->all();

        return view('settings.index', [
            'settings' => $settings,
            'smsEnvironmentEnabled' => (bool) config('services.sms.enabled', false),
            'smsGatewayConfigured' => filled(
                config('services.sms.semaphore.api_key')
            ),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'school_name' => ['required', 'string', 'max:255'],
            'school_address' => ['nullable', 'string', 'max:1000'],
            'school_phone' => ['nullable', 'string', 'max:50'],
            'school_email' => ['nullable', 'email', 'max:255'],
            'academic_year' => ['required', 'string', 'max:50'],
            'semester' => ['required', 'string', 'max:50'],
            'sms_enabled' => ['required', 'boolean'],
        ]);

        $validated['sms_enabled'] = $request->boolean('sms_enabled') ? '1' : '0';

        DB::transaction(function () use ($validated): void {
            foreach (self::SETTINGS as $key => $group) {
                Setting::updateOrCreate(
                    ['key' => $key],
                    [
                        'value' => $validated[$key] ?? null,
                        'group' => $group,
                    ]
                );
            }
        });

        return redirect()
            ->route('admin.settings.index')
            ->with('success', 'System settings saved.');
    }
}
