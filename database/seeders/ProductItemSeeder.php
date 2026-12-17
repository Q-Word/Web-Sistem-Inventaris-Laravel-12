<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Cause;
use App\Models\Inventory;
use App\Models\ProductIn;
use App\Models\ProductItem;
use App\Models\ProductOut;
use App\Models\Source;
use App\Models\Unit;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductItemSeeder extends Seeder
{
    /**
     * Seed master data, inventories, product items, product ins, and product outs
     * integrated with users from ShieldSeeder.
     */
    public function run(): void
    {
        $superAdmin = User::where('email', 'superadmin@gmail.com')->first();
        $inventoryOfficer = User::where('email', 'manager@gmail.com')->first();

        if (! $superAdmin || ! $inventoryOfficer) {
            $this->call(ShieldSeeder::class);

            $superAdmin = User::where('email', 'superadmin@gmail.com')->firstOrFail();
            $inventoryOfficer = User::where('email', 'manager@gmail.com')->firstOrFail();
        }

        $now = Carbon::now();

        DB::transaction(function () use ($superAdmin, $inventoryOfficer, $now): void {
            // 1. Master Data: Categories, Units, Sources, Causes
            $categories = $this->seedByName(Category::class, [
                'elektronik' => 'Elektronik & Komputer',
                'furnitur' => 'Furnitur & Perlengkapan',
                'kendaraan' => 'Kendaraan Operasional',
                'jaringan' => 'Peralatan Jaringan',
            ]);

            $units = $this->seedByName(Unit::class, [
                'unit' => 'Unit',
                'buah' => 'Buah',
                'set' => 'Set',
            ]);

            $sources = $this->seedByName(Source::class, [
                'internal' => 'Pengadaan Internal',
                'apbd' => 'APBD / Anggaran Pemerintah',
                'hibah' => 'Hibah Instansi',
            ]);

            $causes = $this->seedByName(Cause::class, [
                'rusak' => 'Rusak Berat',
                'mutasi' => 'Mutasi / Dipindahtangankan',
                'hapus' => 'Penghapusan Aset',
                'habis' => 'Masa Pakai Habis',
            ]);

            // 2. Inventories (stok dihitung ulang otomatis dari item berstatus 'available')
            $inventoryDefinitions = [
                'INV-ELK-001' => [
                    'name' => 'Laptop Operasional',
                    'category_id' => $categories['elektronik']->id,
                    'unit_id' => $units['unit']->id,
                    'description' => '<p>Perangkat laptop kerja untuk operasional staf dan manajemen.</p>',
                ],
                'INV-ELK-002' => [
                    'name' => 'Printer & Scanner Kantor',
                    'category_id' => $categories['elektronik']->id,
                    'unit_id' => $units['unit']->id,
                    'description' => '<p>Perangkat cetak dan pemindai dokumen administrasi kantor.</p>',
                ],
                'INV-FRN-001' => [
                    'name' => 'Meja Kerja Staf',
                    'category_id' => $categories['furnitur']->id,
                    'unit_id' => $units['buah']->id,
                    'description' => '<p>Meja kerja ruang operasional dan administrasi.</p>',
                ],
                'INV-FRN-002' => [
                    'name' => 'Kursi Kerja Ergonomis',
                    'category_id' => $categories['furnitur']->id,
                    'unit_id' => $units['buah']->id,
                    'description' => '<p>Kursi kerja ergonomis untuk ruang staf dan ruang rapat.</p>',
                ],
                'INV-JAR-001' => [
                    'name' => 'Perangkat Jaringan & Router',
                    'category_id' => $categories['jaringan']->id,
                    'unit_id' => $units['set']->id,
                    'description' => '<p>Perangkat router, switch, dan access point jaringan kantor.</p>',
                ],
                'INV-KDR-001' => [
                    'name' => 'Kendaraan Operasional Dinas',
                    'category_id' => $categories['kendaraan']->id,
                    'unit_id' => $units['unit']->id,
                    'description' => '<p>Armada kendaraan roda dua dan roda empat operasional kantor.</p>',
                ],
            ];

            $inventories = [];
            foreach ($inventoryDefinitions as $code => $attributes) {
                $inventories[$code] = Inventory::firstOrCreate(
                    ['inventory_code' => $code],
                    [
                        'name' => $attributes['name'],
                        'category_id' => $attributes['category_id'],
                        'unit_id' => $attributes['unit_id'],
                        'stock' => 0,
                        'description' => $attributes['description'],
                    ]
                );
            }

            // 3. Product Items + ProductIn + ProductOut (distribusi lintas 11 bulan terakhir)
            $items = [
                // --- INV-ELK-001: Laptop Operasional (3 available, 1 unavailable) ---
                [
                    'inventory_code' => 'INV-ELK-001',
                    'registration_number' => 1,
                    'name' => 'Laptop ThinkPad X1 Carbon Gen 11',
                    'brand' => 'Lenovo',
                    'type' => 'ThinkPad X1 Carbon',
                    'size' => '14 Inch',
                    'material' => 'Carbon Fiber & Magnesium',
                    'in_months_ago' => 10,
                    'in_day_offset' => 4,
                    'source' => 'internal',
                    'price' => 24500000.00,
                    'description' => '<p>Digunakan oleh Kepala Divisi Operasional.</p>',
                    'in_user' => $superAdmin->id,
                    'in_description' => 'Pengadaan laptop operasional batch Q1.',
                    'status' => 'available',
                ],
                [
                    'inventory_code' => 'INV-ELK-001',
                    'registration_number' => 2,
                    'name' => 'Laptop Latitude 5440',
                    'brand' => 'Dell',
                    'type' => 'Latitude 5440',
                    'size' => '14 Inch',
                    'material' => 'Polikarbonat & Aluminium',
                    'in_months_ago' => 8,
                    'in_day_offset' => 11,
                    'source' => 'internal',
                    'price' => 16800000.00,
                    'description' => '<p>Unit laptop untuk staf administrasi keuangan.</p>',
                    'in_user' => $inventoryOfficer->id,
                    'in_description' => 'Penerimaan pengadaan unit kerja staf administrasi.',
                    'status' => 'available',
                ],
                [
                    'inventory_code' => 'INV-ELK-001',
                    'registration_number' => 3,
                    'name' => 'Laptop ExpertBook B1',
                    'brand' => 'ASUS',
                    'type' => 'B1402CBA',
                    'size' => '14 Inch',
                    'material' => 'Aluminium Alloy',
                    'in_months_ago' => 7,
                    'in_day_offset' => 6,
                    'source' => 'apbd',
                    'price' => 11250000.00,
                    'description' => '<p>Unit mengalami kerusakan motherboard di luar garansi.</p>',
                    'in_user' => $inventoryOfficer->id,
                    'in_description' => 'Barang masuk dari pengadaan APBD tahap I.',
                    'status' => 'unavailable',
                    'out' => [
                        'months_ago' => 2,
                        'day_offset' => 14,
                        'cause' => 'rusak',
                        'user_id' => $superAdmin->id,
                        'description' => 'Dikeluarkan karena kerusakan mainboard dan tidak ekonomis diperbaiki.',
                    ],
                ],
                [
                    'inventory_code' => 'INV-ELK-001',
                    'registration_number' => 4,
                    'name' => 'Laptop MacBook Pro M3',
                    'brand' => 'Apple',
                    'type' => 'MacBook Pro 14',
                    'size' => '14.2 Inch',
                    'material' => 'Aluminium Unibody',
                    'in_months_ago' => 2,
                    'in_day_offset' => 9,
                    'source' => 'internal',
                    'price' => 28900000.00,
                    'description' => '<p>Perangkat pengembangan aplikasi dan desain UI/UX.</p>',
                    'in_user' => $superAdmin->id,
                    'in_description' => 'Penambahan perangkat kerja tim IT.',
                    'status' => 'available',
                ],

                // --- INV-ELK-002: Printer & Scanner Kantor (2 available, 1 unavailable) ---
                [
                    'inventory_code' => 'INV-ELK-002',
                    'registration_number' => 1,
                    'name' => 'Printer EcoTank L5290',
                    'brand' => 'Epson',
                    'type' => 'L5290 Wi-Fi All-in-One',
                    'size' => '375 x 347 x 237 mm',
                    'material' => 'Plastik ABS',
                    'in_months_ago' => 9,
                    'in_day_offset' => 12,
                    'source' => 'internal',
                    'price' => 4650000.00,
                    'description' => '<p>Ditempatkan di ruang tata usaha lantai 1.</p>',
                    'in_user' => $inventoryOfficer->id,
                    'in_description' => 'Penerimaan printer ruang tata usaha.',
                    'status' => 'available',
                ],
                [
                    'inventory_code' => 'INV-ELK-002',
                    'registration_number' => 2,
                    'name' => 'Scanner Dokumen ADS-2700W',
                    'brand' => 'Brother',
                    'type' => 'ADS-2700W',
                    'size' => '299 x 206 x 178 mm',
                    'material' => 'Plastik ABS',
                    'in_months_ago' => 6,
                    'in_day_offset' => 18,
                    'source' => 'hibah',
                    'price' => 5400000.00,
                    'description' => '<p>Scanner arsip digitalisasi dokumen surat masuk.</p>',
                    'in_user' => $superAdmin->id,
                    'in_description' => 'Hibah perangkat digitalisasi arsip.',
                    'status' => 'available',
                ],
                [
                    'inventory_code' => 'INV-ELK-002',
                    'registration_number' => 3,
                    'name' => 'Printer LaserJet Pro M15w',
                    'brand' => 'HP',
                    'type' => 'LaserJet Pro M15w',
                    'size' => '346 x 189 x 159 mm',
                    'material' => 'Plastik ABS',
                    'in_months_ago' => 10,
                    'in_day_offset' => 16,
                    'source' => 'internal',
                    'price' => 2150000.00,
                    'description' => '<p>Unit dipindahkan ke kantor cabang pembantu.</p>',
                    'in_user' => $inventoryOfficer->id,
                    'in_description' => 'Pengadaan printer cadangan lantai 2.',
                    'status' => 'unavailable',
                    'out' => [
                        'months_ago' => 4,
                        'day_offset' => 8,
                        'cause' => 'mutasi',
                        'user_id' => $inventoryOfficer->id,
                        'description' => 'Mutasi aset ke unit layanan cabang pembantu.',
                    ],
                ],

                // --- INV-FRN-001: Meja Kerja Staf (2 available, 1 unavailable) ---
                [
                    'inventory_code' => 'INV-FRN-001',
                    'registration_number' => 1,
                    'name' => 'Meja Kerja L-Shape 140cm',
                    'brand' => 'Informa',
                    'type' => 'Odyssey L-Desk',
                    'size' => '140 x 120 x 75 cm',
                    'material' => 'MDF & Rangka Besi',
                    'in_months_ago' => 8,
                    'in_day_offset' => 3,
                    'source' => 'apbd',
                    'price' => 2750000.00,
                    'description' => '<p>Meja kerja ruang manajemen lantai 2.</p>',
                    'in_user' => $superAdmin->id,
                    'in_description' => 'Pengadaan furnitur ruang kerja baru.',
                    'status' => 'available',
                ],
                [
                    'inventory_code' => 'INV-FRN-001',
                    'registration_number' => 2,
                    'name' => 'Meja Kerja Minimalis 120cm',
                    'brand' => 'Chitose',
                    'type' => 'C-Desk 120',
                    'size' => '120 x 60 x 75 cm',
                    'material' => 'Particle Board & Baja',
                    'in_months_ago' => 5,
                    'in_day_offset' => 15,
                    'source' => 'internal',
                    'price' => 1650000.00,
                    'description' => '<p>Meja kerja standar staf operasional.</p>',
                    'in_user' => $inventoryOfficer->id,
                    'in_description' => 'Pengadaan meja tambahan staf.',
                    'status' => 'available',
                ],
                [
                    'inventory_code' => 'INV-FRN-001',
                    'registration_number' => 3,
                    'name' => 'Meja Arsip Kayu Jati',
                    'brand' => 'Olympic',
                    'type' => 'Archive Table 150',
                    'size' => '150 x 70 x 75 cm',
                    'material' => 'Kayu Solid',
                    'in_months_ago' => 11,
                    'in_day_offset' => 7,
                    'source' => 'apbd',
                    'price' => 2300000.00,
                    'description' => '<p>Meja arsip lama yang sudah lapuk.</p>',
                    'in_user' => $superAdmin->id,
                    'in_description' => 'Pencatatan ulang meja ruang arsip.',
                    'status' => 'unavailable',
                    'out' => [
                        'months_ago' => 5,
                        'day_offset' => 20,
                        'cause' => 'hapus',
                        'user_id' => $superAdmin->id,
                        'description' => 'Penghapusan aset inventaris karena kondisi rangka sudah rapuh.',
                    ],
                ],

                // --- INV-FRN-002: Kursi Ergonomis (2 available, 0 unavailable) ---
                [
                    'inventory_code' => 'INV-FRN-002',
                    'registration_number' => 1,
                    'name' => 'Kursi Kerja Mesh High-Back',
                    'brand' => 'Fantech',
                    'type' => 'OCA258 Pro',
                    'size' => '64 x 62 x 118 cm',
                    'material' => 'Nylon Mesh & Steel Base',
                    'in_months_ago' => 4,
                    'in_day_offset' => 10,
                    'source' => 'internal',
                    'price' => 2250000.00,
                    'description' => '<p>Kursi ergonomis ruang kerja tim teknis.</p>',
                    'in_user' => $inventoryOfficer->id,
                    'in_description' => 'Pengadaan kursi ergonomis tahap II.',
                    'status' => 'available',
                ],
                [
                    'inventory_code' => 'INV-FRN-002',
                    'registration_number' => 2,
                    'name' => 'Kursi Rapat Hidrolik',
                    'brand' => 'Chairman',
                    'type' => 'SC 1908',
                    'size' => '60 x 58 x 105 cm',
                    'material' => 'Oscar Leather & Chrome',
                    'in_months_ago' => 1,
                    'in_day_offset' => 12,
                    'source' => 'internal',
                    'price' => 1850000.00,
                    'description' => '<p>Kursi untuk ruang rapat utama.</p>',
                    'in_user' => $superAdmin->id,
                    'in_description' => 'Pengadaan kelengkapan ruang rapat.',
                    'status' => 'available',
                ],

                // --- INV-JAR-001: Perangkat Jaringan & Router (2 available, 1 unavailable) ---
                [
                    'inventory_code' => 'INV-JAR-001',
                    'registration_number' => 1,
                    'name' => 'Router Gateway RB5009UG+S+IN',
                    'brand' => 'MikroTik',
                    'type' => 'RB5009UG+S+IN',
                    'size' => '220 x 125 x 22 mm',
                    'material' => 'Aluminium Casing',
                    'in_months_ago' => 7,
                    'in_day_offset' => 21,
                    'source' => 'internal',
                    'price' => 3850000.00,
                    'description' => '<p>Router utama manajemen bandwidth internet kantor.</p>',
                    'in_user' => $superAdmin->id,
                    'in_description' => 'Upgrade infrastruktur jaringan inti.',
                    'status' => 'available',
                ],
                [
                    'inventory_code' => 'INV-JAR-001',
                    'registration_number' => 2,
                    'name' => 'Managed Switch 24-Port PoE',
                    'brand' => 'Ubiquiti',
                    'type' => 'USW-24-PoE',
                    'size' => '442 x 200 x 44 mm',
                    'material' => 'SGCC Steel',
                    'in_months_ago' => 3,
                    'in_day_offset' => 5,
                    'source' => 'apbd',
                    'price' => 6900000.00,
                    'description' => '<p>Terpasang di rak server lantai 1.</p>',
                    'in_user' => $inventoryOfficer->id,
                    'in_description' => 'Pemasangan switch distribusi LAN lantai 1.',
                    'status' => 'available',
                ],
                [
                    'inventory_code' => 'INV-JAR-001',
                    'registration_number' => 3,
                    'name' => 'Access Point UniFi AP AC Lite',
                    'brand' => 'Ubiquiti',
                    'type' => 'UAP-AC-Lite',
                    'size' => '160 x 160 x 31 mm',
                    'material' => 'Polikarbonat',
                    'in_months_ago' => 9,
                    'in_day_offset' => 2,
                    'source' => 'hibah',
                    'price' => 1450000.00,
                    'description' => '<p>Perangkat mati total akibat lonjakan listrik.</p>',
                    'in_user' => $inventoryOfficer->id,
                    'in_description' => 'Barang masuk hibah perangkat Wi-Fi.',
                    'status' => 'unavailable',
                    'out' => [
                        'months_ago' => 1,
                        'day_offset' => 19,
                        'cause' => 'rusak',
                        'user_id' => $inventoryOfficer->id,
                        'description' => 'Rusak berat pada modul PoE setelah gangguan kelistrikan.',
                    ],
                ],

                // --- INV-KDR-001: Kendaraan Operasional Dinas (2 available, 1 unavailable) ---
                [
                    'inventory_code' => 'INV-KDR-001',
                    'registration_number' => 1,
                    'name' => 'Mobil Operasional Avanza 1.5 G',
                    'brand' => 'Toyota',
                    'type' => 'Avanza 1.5 G M/T',
                    'size' => '4395 x 1730 x 1665 mm',
                    'material' => 'Baja & Komposit Otomotif',
                    'in_months_ago' => 8,
                    'in_day_offset' => 19,
                    'source' => 'apbd',
                    'price' => 265000000.00,
                    'nomor_pabrik' => 'TYT-2025-884120',
                    'nomor_rangka' => 'MHKM5EA2JPK091234',
                    'nomor_mesin' => '2NRFE901283',
                    'nomor_polisi' => 'B 1428 KOP',
                    'nomor_bpkb' => 'T-09812345',
                    'description' => '<p>Kendaraan dinas operasional antar-instansi.</p>',
                    'in_user' => $superAdmin->id,
                    'in_description' => 'Serah terima kendaraan roda 4 pengadaan APBD.',
                    'status' => 'available',
                ],
                [
                    'inventory_code' => 'INV-KDR-001',
                    'registration_number' => 2,
                    'name' => 'Motor Kurir Operasional Vario 160',
                    'brand' => 'Honda',
                    'type' => 'Vario 160 CBS',
                    'size' => '1929 x 679 x 1088 mm',
                    'material' => 'Rangka eSAF & ABS Body',
                    'in_months_ago' => 3,
                    'in_day_offset' => 17,
                    'source' => 'internal',
                    'price' => 27800000.00,
                    'nomor_pabrik' => 'AHM-2026-441092',
                    'nomor_rangka' => 'MH1KF811XPK330192',
                    'nomor_mesin' => 'KF81E1330192',
                    'nomor_polisi' => 'B 4812 KOP',
                    'nomor_bpkb' => 'U-11450298',
                    'description' => '<p>Kendaraan operasional kurir pengiriman berkas.</p>',
                    'in_user' => $inventoryOfficer->id,
                    'in_description' => 'Pengadaan motor dinas kurir dokumen.',
                    'status' => 'available',
                ],
                [
                    'inventory_code' => 'INV-KDR-001',
                    'registration_number' => 3,
                    'name' => 'Motor Dinas Supra X 125 FI',
                    'brand' => 'Honda',
                    'type' => 'Supra X 125 FI',
                    'size' => '1918 x 709 x 1101 mm',
                    'material' => 'Rangka Tubular Baja',
                    'in_months_ago' => 11,
                    'in_day_offset' => 5,
                    'source' => 'apbd',
                    'price' => 19500000.00,
                    'nomor_pabrik' => 'AHM-2021-118204',
                    'nomor_rangka' => 'MH1JB911XLK118204',
                    'nomor_mesin' => 'JB91E1118204',
                    'nomor_polisi' => 'B 3109 KOP',
                    'nomor_bpkb' => 'R-05419283',
                    'description' => '<p>Unit telah melewati batas usia pakai ekonomis kendaraan dinas.</p>',
                    'in_user' => $superAdmin->id,
                    'in_description' => 'Pencatatan awal unit kendaraan dinas lama.',
                    'status' => 'unavailable',
                    'out' => [
                        'months_ago' => 0,
                        'day_offset' => 2,
                        'cause' => 'habis',
                        'user_id' => $superAdmin->id,
                        'description' => 'Dikeluarkan untuk proses lelang/penghapusan karena masa pakai habis.',
                    ],
                ],
            ];

            foreach ($items as $itemData) {
                $inventory = $inventories[$itemData['inventory_code']];
                $source = $sources[$itemData['source']];

                $inDate = $this->resolvePastDate(
                    $now,
                    $itemData['in_months_ago'],
                    $itemData['in_day_offset']
                );
                $inTimestamp = $inDate->copy()->setTime(9, 0, 0);

                $outDate = null;
                $outTimestamp = null;
                if ($itemData['status'] === 'unavailable' && isset($itemData['out'])) {
                    $outDate = $this->resolvePastDate(
                        $now,
                        $itemData['out']['months_ago'],
                        $itemData['out']['day_offset']
                    );
                    if ($outDate->lt($inDate)) {
                        $outDate = $inDate->copy()->addDays(1);
                    }
                    $outTimestamp = $outDate->copy()->setTime(14, 30, 0);
                }

                // Cek idempotensi berdasarkan (inventory_id, registration_number)
                $productItem = ProductItem::withTrashed()
                    ->where('inventory_id', $inventory->id)
                    ->where('registration_number', $itemData['registration_number'])
                    ->first();

                if (! $productItem) {
                    $productItem = new ProductItem([
                        'inventory_id' => $inventory->id,
                        'name' => $itemData['name'],
                        'registration_number' => $itemData['registration_number'],
                        'brand' => $itemData['brand'],
                        'type' => $itemData['type'],
                        'size' => $itemData['size'],
                        'material' => $itemData['material'],
                        'production_date' => $inDate->toDateString(),
                        'nomor_pabrik' => $itemData['nomor_pabrik'] ?? null,
                        'nomor_rangka' => $itemData['nomor_rangka'] ?? null,
                        'nomor_mesin' => $itemData['nomor_mesin'] ?? null,
                        'nomor_polisi' => $itemData['nomor_polisi'] ?? null,
                        'nomor_bpkb' => $itemData['nomor_bpkb'] ?? null,
                        'source_id' => $source->id,
                        'price' => $itemData['price'],
                        'description' => $itemData['description'],
                        'status' => $itemData['status'],
                    ]);
                    $productItem->created_at = $inTimestamp;
                    $productItem->updated_at = $outTimestamp ?? $inTimestamp;
                    $productItem->save();
                }

                // Pastikan setiap ProductItem memiliki record ProductIn
                $existingIn = ProductIn::where('product_item_id', $productItem->id)->first();
                if (! $existingIn) {
                    $productIn = new ProductIn([
                        'user_id' => $itemData['in_user'],
                        'product_item_id' => $productItem->id,
                        'source_id' => $source->id,
                        'in_date' => $inDate->toDateString(),
                        'description' => $itemData['in_description'] ?? $itemData['description'],
                    ]);
                    $productIn->created_at = $inTimestamp;
                    $productIn->updated_at = $inTimestamp;
                    $productIn->save();
                }

                // Pastikan ProductItem berstatus 'unavailable' memiliki record ProductOut
                if ($itemData['status'] === 'unavailable' && isset($itemData['out'])) {
                    $existingOut = ProductOut::where('product_item_id', $productItem->id)->first();
                    if (! $existingOut) {
                        $cause = $causes[$itemData['out']['cause']];

                        $productOut = new ProductOut([
                            'user_id' => $itemData['out']['user_id'],
                            'product_item_id' => $productItem->id,
                            'cause_id' => $cause->id,
                            'out_date' => $outDate->toDateString(),
                            'description' => $itemData['out']['description'],
                        ]);
                        $productOut->created_at = $outTimestamp;
                        $productOut->updated_at = $outTimestamp;
                        $productOut->save();
                    }
                }
            }

            // 4. Sinkronkan stok tiap Inventory agar selalu sesuai dengan jumlah ProductItem 'available'
            foreach ($inventories as $inventory) {
                $availableStock = ProductItem::query()
                    ->where('inventory_id', $inventory->id)
                    ->where('status', 'available')
                    ->count();

                $inventory->update(['stock' => $availableStock]);
            }
        });

        $this->command?->info('ProductItem Seeding Completed (master data, inventories, product_items, product_ins, product_outs).');
    }

    /**
     * Seed lookup master records (Category, Unit, Source, Cause) idempotently by name.
     *
     * @param  class-string<\Illuminate\Database\Eloquent\Model>  $modelClass
     * @param  array<string, string>  $definitions
     * @return array<string, \Illuminate\Database\Eloquent\Model>
     */
    private function seedByName(string $modelClass, array $definitions): array
    {
        $records = [];

        foreach ($definitions as $key => $name) {
            $records[$key] = $modelClass::firstOrCreate(['name' => $name]);
        }

        return $records;
    }

    /**
     * Compute a valid past date within the target month without overflowing or exceeding today.
     */
    private function resolvePastDate(Carbon $now, int $monthsAgo, int $dayOffset): Carbon
    {
        if ($monthsAgo <= 0) {
            $date = $now->copy()->subDays(max(1, $dayOffset));

            return $date->gt($now) ? $now->copy() : $date;
        }

        $date = $now->copy()
            ->startOfMonth()
            ->subMonthsNoOverflow($monthsAgo)
            ->addDays(min(25, max(0, $dayOffset)));

        return $date->gt($now) ? $now->copy() : $date;
    }
}
