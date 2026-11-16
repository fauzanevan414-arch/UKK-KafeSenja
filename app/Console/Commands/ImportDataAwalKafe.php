<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Throwable;

#[Signature('app:import-data-awal-kafe')]
#[Description('Mengimpor data awal bahan, menu, dan resep dari CSV')]
class ImportDataAwalKafe extends Command
{
    public function handle(): int
    {
        $file = base_path('database/csv/varian-c-kafe/bahan.csv');

        if (!file_exists($file)) {
            $this->error('File bahan.csv tidak ditemukan.');
            return self::FAILURE;
        }

        $csv = fopen($file, 'r');

        if ($csv === false) {
            $this->error('File bahan.csv gagal dibuka.');
            return self::FAILURE;
        }

        $header = fgetcsv($csv);

        if (!$header) {
            fclose($csv);
            $this->error('File bahan.csv kosong atau tidak valid.');
            return self::FAILURE;
        }

        // Menghapus BOM jika ada.
        $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', $header[0]);

        $berhasil = 0;
        $dilewati = 0;

        while (($data = fgetcsv($csv)) !== false) {
            if (count($data) !== count($header)) {
                $dilewati++;
                continue;
            }

            $row = array_combine($header, $data);

            $kode = trim($row['kode'] ?? '');
            $nama = trim($row['nama_bahan'] ?? '');
            $stok = $row['stok_awal'] ?? '';
            $satuan = strtolower(trim($row['satuan'] ?? ''));
            $harga = $row['harga_per_satuan'] ?? '';

            // Validasi data wajib.
            if (
                $kode === '' ||
                $nama === '' ||
                !is_numeric($stok) ||
                !is_numeric($harga) ||
                (float) $stok < 0 ||
                (float) $harga < 0
            ) {
                $dilewati++;
                continue;
            }

            // Konversi ke satuan dasar database.
            switch ($satuan) {
                case 'kg':
                    $satuanDasar = 'g';
                    $stokDasar = (float) $stok * 1000;
                    $hargaDasar = (float) $harga / 1000;
                    break;

                case 'liter':
                    $satuanDasar = 'ml';
                    $stokDasar = (float) $stok * 1000;
                    $hargaDasar = (float) $harga / 1000;
                    break;

                case 'g':
                case 'ml':
                case 'pcs':
                    $satuanDasar = $satuan;
                    $stokDasar = (float) $stok;
                    $hargaDasar = (float) $harga;
                    break;

                default:
                    $dilewati++;
                    continue 2;
            }

            try {
                $sudahAda = DB::table('bahans')
                    ->where('kode', $kode)
                    ->orWhereRaw('LOWER(nama) = ?', [mb_strtolower($nama)])
                    ->exists();

                if ($sudahAda) {
                    $dilewati++;
                    continue;
                }

                DB::table('bahans')->insert([
                    'kode' => $kode,
                    'nama' => $nama,
                    'satuan_dasar' => $satuanDasar,
                    'stok' => $stokDasar,
                    'batas_minimum' => 0,
                    'harga_per_satuan_dasar' => $hargaDasar,
                    'harga_diperbarui_pada' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $berhasil++;
            } catch (Throwable $e) {
                $dilewati++;
                $this->warn("Baris {$kode} dilewati: {$e->getMessage()}");
            }
        }


        fclose($csv);

        // Import data menu.
        $fileMenu = base_path('database/csv/varian-c-kafe/menu.csv');

        if (!file_exists($fileMenu)) {
            $this->error('File menu.csv tidak ditemukan.');
            return self::FAILURE;
        }

        $csvMenu = fopen($fileMenu, 'r');
        $headerMenu = fgetcsv($csvMenu);

        $headerMenu[0] = preg_replace('/^\xEF\xBB\xBF/', '', $headerMenu[0]);

        $menuBerhasil = 0;
        $menuDilewati = 0;

        while (($dataMenu = fgetcsv($csvMenu)) !== false) {
            if (count($dataMenu) !== count($headerMenu)) {
                $menuDilewati++;
                continue;
            }

            $rowMenu = array_combine($headerMenu, $dataMenu);

            $kode = trim($rowMenu['kode'] ?? '');
            $nama = trim($rowMenu['nama_menu'] ?? '');
            $kategori = trim($rowMenu['kategori'] ?? '');
            $harga = $rowMenu['harga_jual'] ?? '';

            if (
                $kode === '' ||
                $nama === '' ||
                !in_array($kategori, ['Makanan', 'Minuman'], true) ||
                !is_numeric($harga) ||
                (float) $harga <= 0
            ) {
                $menuDilewati++;
                continue;
            }

            $sudahAda = DB::table('menus')
                ->where('kode', $kode)
                ->orWhereRaw('LOWER(nama) = ?', [mb_strtolower($nama)])
                ->exists();

            if ($sudahAda) {
                $menuDilewati++;
                continue;
            }

            try {
                DB::table('menus')->insert([
                    'kode' => $kode,
                    'nama' => $nama,
                    'kategori' => $kategori,
                    'harga_jual' => $harga,
                    'status_menu' => 'Aktif',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $menuBerhasil++;
            } catch (Throwable $e) {
                $menuDilewati++;
                $this->warn("Menu {$kode} dilewati: {$e->getMessage()}");
            }
        }

        fclose($csvMenu);

        $this->info('Import bahan selesai.');
        $this->info("Bahan berhasil: {$berhasil}");
        $this->info("Bahan dilewati: {$dilewati}");

        $this->info('Import menu selesai.');
        $this->info("Menu berhasil: {$menuBerhasil}");

        $this->info("Menu dilewati: {$menuDilewati}");

        // Import data resep.
        $fileResep = base_path('database/csv/varian-c-kafe/resep.csv');

        if (!file_exists($fileResep)) {
            $this->error('File resep.csv tidak ditemukan.');
            return self::FAILURE;
        }

        $csvResep = fopen($fileResep, 'r');
        $headerResep = fgetcsv($csvResep);

        if (!$headerResep) {
            fclose($csvResep);
            $this->error('File resep.csv kosong.');
            return self::FAILURE;
        }

        $headerResep[0] = preg_replace('/^\xEF\xBB\xBF/', '', $headerResep[0]);

        $resepBerhasil = 0;
        $resepDilewati = 0;

        while (($dataResep = fgetcsv($csvResep)) !== false) {
            if (count($dataResep) !== count($headerResep)) {
                $resepDilewati++;
                continue;
            }

            $rowResep = array_combine($headerResep, $dataResep);

            $kodeMenu = trim($rowResep['kode_menu'] ?? '');
            $namaBahan = trim($rowResep['nama_bahan'] ?? '');
            $takaran = $rowResep['takaran'] ?? '';
            $satuan = strtolower(trim($rowResep['satuan'] ?? ''));

            // Menyamakan penulisan nama bahan.
            if (mb_strtolower($namaBahan) === 'biji kopi arabica') {
                $namaBahan = 'Biji kopi arabika';
            }

            if (
                $kodeMenu === '' ||
                $namaBahan === '' ||
                !is_numeric($takaran) ||
                (float) $takaran <= 0 ||
                !in_array($satuan, ['g', 'ml', 'pcs'], true)
            ) {
                $resepDilewati++;
                continue;
            }

            $menu = DB::table('menus')
                ->where('kode', $kodeMenu)
                ->first();

            $bahan = DB::table('bahans')
                ->whereRaw('LOWER(nama) = ?', [mb_strtolower($namaBahan)])
                ->first();

            // Lewati jika menu atau bahan belum terdaftar.
            if (!$menu || !$bahan) {
                $resepDilewati++;
                $this->warn("Resep dilewati: {$kodeMenu} - {$namaBahan}");
                continue;
            }

            // Satuan resep harus sama dengan satuan dasar bahan.
            if ($bahan->satuan_dasar !== $satuan) {
                $resepDilewati++;
                $this->warn("Satuan tidak cocok: {$namaBahan}");
                continue;
            }

            $sudahAda = DB::table('detail_reseps')
                ->where('menu_id', $menu->id)
                ->where('bahan_id', $bahan->id)
                ->exists();

            if ($sudahAda) {
                $resepDilewati++;
                continue;
            }

            try {
                DB::table('detail_reseps')->insert([
                    'menu_id' => $menu->id,
                    'bahan_id' => $bahan->id,
                    'takaran' => $takaran,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $resepBerhasil++;
            } catch (Throwable $e) {
                $resepDilewati++;
                $this->warn("Resep {$kodeMenu} - {$namaBahan} gagal: {$e->getMessage()}");
            }
        }

        fclose($csvResep);

        $this->info('Import resep selesai.');
        $this->info("Resep berhasil: {$resepBerhasil}");
        $this->info("Resep dilewati: {$resepDilewati}");

        // Import stok demo.
        $fileStok = base_path('database/csv/varian-c-kafe/seed_stok_demo.csv');

        if (!file_exists($fileStok)) {
            $this->error('File seed_stok_demo.csv tidak ditemukan.');
            return self::FAILURE;
        }

        $csvStok = fopen($fileStok, 'r');
        $headerStok = fgetcsv($csvStok);

        if (!$headerStok) {
            fclose($csvStok);
            $this->error('File seed_stok_demo.csv kosong.');
            return self::FAILURE;
        }

        $headerStok[0] = preg_replace('/^\xEF\xBB\xBF/', '', $headerStok[0]);

        $stokBerhasil = 0;
        $stokDilewati = 0;

        while (($dataStok = fgetcsv($csvStok)) !== false) {
            if (count($dataStok) !== count($headerStok)) {
                $stokDilewati++;
                continue;
            }

            $rowStok = array_combine($headerStok, $dataStok);

            $namaBahan = trim($rowStok['nama_bahan'] ?? '');
            $jumlah = $rowStok['jumlah'] ?? '';
            $satuan = strtolower(trim($rowStok['satuan'] ?? ''));

            if (
                $namaBahan === '' ||
                !is_numeric($jumlah) ||
                (float) $jumlah < 0
            ) {
                $stokDilewati++;
                continue;
            }

            // Konversi ke satuan dasar.
            if ($satuan === 'liter') {
                $jumlahDasar = (float) $jumlah * 1000;
                $satuanDasar = 'ml';
            } elseif ($satuan === 'kg') {
                $jumlahDasar = (float) $jumlah * 1000;
                $satuanDasar = 'g';
            } else {
                $jumlahDasar = (float) $jumlah;
                $satuanDasar = $satuan;
            }

            $bahan = DB::table('bahans')
                ->whereRaw('LOWER(nama) = ?', [mb_strtolower($namaBahan)])
                ->first();

            if (!$bahan || $bahan->satuan_dasar !== $satuanDasar) {
                $stokDilewati++;
                $this->warn("Stok demo dilewati: {$namaBahan}");
                continue;
            }

            DB::table('bahans')
                ->where('id', $bahan->id)
                ->update([
                    'stok' => $jumlahDasar,
                    'updated_at' => now(),
                ]);

            $stokBerhasil++;
        }

        fclose($csvStok);

        $this->info('Import stok demo selesai.');
        $this->info("Stok berhasil: {$stokBerhasil}");
        $this->info("Stok dilewati: {$stokDilewati}");
        return self::SUCCESS;
    }
}
