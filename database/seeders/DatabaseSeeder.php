<?php
namespace Database\Seeders;
use App\Models\Service;
use Illuminate\Database\Seeder;
class DatabaseSeeder extends Seeder {
    public function run(): void {
        foreach([
            ['diagnostic','Pengecekan laptop','Pemeriksaan awal untuk mengetahui kemungkinan sumber kendala.',30000],
            ['software','Instalasi software','Pemasangan aplikasi legal dan konfigurasi dasar.',50000],
            ['cleaning','Laptop cleaning','Pembersihan dan perawatan oleh teknisi.',75000],
            ['maintenance','Perawatan lengkap','Pemeriksaan menyeluruh dan perawatan berkala.',150000],
            ['os','Instalasi sistem operasi','Instalasi sistem operasi legal setelah persetujuan dan pencadangan.',100000]
        ] as [$category,$name,$description,$price]) Service::firstOrCreate(['category'=>$category],compact('name','description','price')+['active'=>true]);
    }
}
