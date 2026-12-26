<?php

namespace Database\Seeders;

use App\Models\Sensor;
use App\Models\Laporan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        File::deleteDirectory(public_path('uploads'));
        File::ensureDirectoryExists(public_path('uploads/laporan'));
        File::copy(database_path('seed-assets/contoh-bukti.png'), public_path('uploads/laporan/contoh-bukti.png'));

        User::create(['name' => 'Administrator', 'email' => 'admin@agrisense.test', 'password' => 'admin123', 'role' => 'admin']);
        $users = [
            User::create(['name' => 'Pak Ujang', 'email' => 'petani1@agrisense.test', 'password' => 'password123', 'role' => 'petani']),
            User::create(['name' => 'Pak Dadang', 'email' => 'petani2@agrisense.test', 'password' => 'password123', 'role' => 'petani']),
        ];

        foreach ([['nama_sensor' => 'Sensor Kelembapan A1', 'jenis_sensor' => 'kelembapan tanah', 'lokasi_lahan' => 'Lahan Padi Ciparay', 'deskripsi' => 'Dipasang di petak A1.', 'ambang_batas' => 60], ['nama_sensor' => 'Sensor Suhu B2', 'jenis_sensor' => 'suhu', 'lokasi_lahan' => 'Kebun Teh Pangalengan', 'deskripsi' => 'Memantau suhu udara.', 'ambang_batas' => 30], ['nama_sensor' => 'Sensor pH C3', 'jenis_sensor' => 'pH', 'lokasi_lahan' => 'Lahan Sayur Lembang Selatan', 'deskripsi' => null, 'ambang_batas' => 7], ['nama_sensor' => 'Sensor Curah Hujan D4', 'jenis_sensor' => 'curah hujan', 'lokasi_lahan' => 'Kebun Kopi Kertasari', 'deskripsi' => 'Pengukur curah hujan harian.', 'ambang_batas' => 100], ['nama_sensor' => 'Sensor Kelembapan E5', 'jenis_sensor' => 'kelembapan tanah', 'lokasi_lahan' => 'Lahan Kentang Pasirjambu', 'deskripsi' => null, 'ambang_batas' => 55], ['nama_sensor' => 'Sensor Suhu F6', 'jenis_sensor' => 'suhu', 'lokasi_lahan' => 'Rumah Kaca Soreang', 'deskripsi' => 'Suhu rumah kaca tomat.', 'ambang_batas' => 35], ['nama_sensor' => 'Sensor pH G7', 'jenis_sensor' => 'pH', 'lokasi_lahan' => 'Lahan Padi Majalaya', 'deskripsi' => null, 'ambang_batas' => null], ['nama_sensor' => 'Sensor Curah Hujan H8', 'jenis_sensor' => 'curah hujan', 'lokasi_lahan' => 'Lahan Jagung Ciwidey', 'deskripsi' => 'Sensor cadangan.', 'ambang_batas' => 120]] as $row) {
            Sensor::create($row);
        }

        foreach ([['user' => 0, 'sensor_id' => 1, 'deskripsi_laporan' => 'Pembacaan kelembapan tidak normal sejak kemarin.'], ['user' => 0, 'sensor_id' => 4, 'deskripsi_laporan' => 'Sensor curah hujan tidak mengirim data.'], ['user' => 1, 'sensor_id' => 2, 'deskripsi_laporan' => 'Casing sensor suhu retak terkena hujan.']] as $i => $row) {
            $row['user_id'] = $users[$row['user']]->id;
            unset($row['user']);
            if ($i === 0) {
                $row['nama_file'] = 'contoh-bukti.png';
            }
            Laporan::create($row);
        }
    }
}
