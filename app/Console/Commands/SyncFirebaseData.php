<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Kreait\Firebase\Contract\Database;
use App\Models\SensorData;

class SyncFirebaseData extends Command
{
    protected $signature = 'firebase:sync';
    protected $description = 'Sync data sensor dari Firebase ke MySQL';

    protected $database;

    public function __construct(Database $database)
    {
        parent::__construct();
        $this->database = $database;
    }

    public function handle()
    {
        $this->info('Mengambil data dari Firebase...');

        try {
            $reference = $this->database->getReference('sapi_1');
            $snapshot = $reference->getSnapshot();
            $data = $snapshot->getValue();

            if (!$data) {
                $this->info('Tidak ada data di Firebase.');
                return;
            }

            // Simpan ke MySQL
            SensorData::create([
                'device' => 'sapi_1',
                'suhu' => $data['suhu'] ?? 0,
                'suhu_lingkungan' => $data['suhu_lingkungan'] ?? 0,
                'lembap' => $data['lembap'] ?? 0,
                'acc_x' => $data['acc_x'] ?? 0,
                'acc_y' => $data['acc_y'] ?? 0,
                'acc_z' => $data['acc_z'] ?? 0,
                'gyro_x' => $data['gyro_x'] ?? 0,
                'gyro_y' => $data['gyro_y'] ?? 0,
                'gyro_z' => $data['gyro_z'] ?? 0,
            ]);

            $this->info('Data berhasil disimpan ke MySQL!');
            $this->info('Suhu tubuh : ' . ($data['suhu'] ?? 0));
            $this->info('Acc X      : ' . ($data['acc_x'] ?? 0));

        } catch (\Exception $e) {
            $this->error('Error: ' . $e->getMessage());
        }
    }
}