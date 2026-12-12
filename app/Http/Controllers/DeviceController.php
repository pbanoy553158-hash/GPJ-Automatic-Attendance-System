<?php

namespace App\Http\Controllers;

use App\Models\Device;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DeviceController extends Controller
{
    private const ONLINE_WINDOW_MINUTES = 2;

    public function index(Request $request): View
    {
        $cutoff = now()->subMinutes(self::ONLINE_WINDOW_MINUTES);
        $query = Device::query();

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));

            $query->where(function ($devices) use ($search): void {
                $devices->where('name', 'like', "%{$search}%")
                    ->orWhere('device_id', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%");
            });
        }

        if ($request->input('status') === 'online') {
            $query->where('is_active', true)
                ->where('last_heartbeat_at', '>=', $cutoff);
        } elseif ($request->input('status') === 'offline') {
            $query->where(function ($devices) use ($cutoff): void {
                $devices->where('is_active', false)
                    ->orWhereNull('last_heartbeat_at')
                    ->orWhere('last_heartbeat_at', '<', $cutoff);
            });
        } elseif ($request->input('status') === 'inactive') {
            $query->where('is_active', false);
        } elseif ($request->input('status') === 'active') {
            $query->where('is_active', true);
        }

        $devices = $query
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('devices.index', [
            'devices' => $devices,
            'summary' => [
                'total' => Device::count(),
                'active' => Device::where('is_active', true)->count(),
                'online' => Device::where('is_active', true)
                    ->where('last_heartbeat_at', '>=', $cutoff)
                    ->count(),
            ],
        ]);
    }

    public function create(): View
    {
        return view('devices.form', [
            'device' => new Device,
            'isEdit' => false,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'device_id' => [
                'required',
                'string',
                'max:255',
                Rule::unique('devices', 'device_id'),
            ],
            'name' => ['required', 'string', 'max:255'],
            'model' => ['nullable', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
        ]);

        $device = Device::create([
            ...$validated,
            'device_token' => Str::random(64),
            'status' => 'offline',
            'is_active' => true,
        ]);

        return redirect()
            ->route('admin.devices.index')
            ->with('newDeviceCredentials', [
                'device_id' => $device->device_id,
                'device_token' => $device->device_token,
            ])
            ->with('success', 'Device registered. Copy its token now; it will not be shown again.');
    }

    public function edit(Device $device): View
    {
        return view('devices.form', [
            'device' => $device,
            'isEdit' => true,
        ]);
    }

    public function update(Request $request, Device $device): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'model' => ['nullable', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
        ]);

        $device->update($validated);

        return redirect()
            ->route('admin.devices.index')
            ->with('success', 'Device details updated.');
    }

    public function toggleActive(Device $device): RedirectResponse
    {
        $device->update([
            'is_active' => ! $device->is_active,
            'status' => 'offline',
            'last_heartbeat_at' => null,
        ]);

        return redirect()
            ->route('admin.devices.index')
            ->with('success', $device->is_active
                ? 'Device activated.'
                : 'Device deactivated.');
    }

    public function rotateToken(Device $device): RedirectResponse
    {
        $device->update([
            'device_token' => Str::random(64),
            'status' => 'offline',
            'last_heartbeat_at' => null,
        ]);

        return redirect()
            ->route('admin.devices.index')
            ->with('newDeviceCredentials', [
                'device_id' => $device->device_id,
                'device_token' => $device->device_token,
            ])
            ->with('success', 'Device token rotated. Update the device firmware before it can reconnect.');
    }
}
