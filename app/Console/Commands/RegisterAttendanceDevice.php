<?php

namespace App\Console\Commands;

use App\Models\Device;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class RegisterAttendanceDevice extends Command
{
    protected $signature = 'device:register';

    protected $description = 'Register an ESP32 attendance device';

    public function handle(): int
    {
        $deviceId = 'ESP32-' . strtoupper(Str::random(8));
        $deviceToken = Str::random(64);

        $device = Device::create([
            'device_id' => $deviceId,
            'name' => 'ESP32 Attendance Scanner',
            'model' => 'DOIT ESP32 DEVKIT V1',
            'location' => 'Main Entrance',
            'device_token' => $deviceToken,
            'status' => 'offline',
            'is_active' => true,
        ]);

        $this->newLine();
        $this->info('ESP32 DEVICE REGISTERED SUCCESSFULLY!');
        $this->line('Device database ID: ' . $device->id);
        $this->line('DEVICE_ID: ' . $deviceId);
        $this->line('DEVICE_TOKEN: ' . $deviceToken);
        $this->newLine();

        $this->warn('Save these credentials securely.');

        return self::SUCCESS;
    }
}
