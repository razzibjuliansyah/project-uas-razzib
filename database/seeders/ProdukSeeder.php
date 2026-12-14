<?php

namespace Database\Seeders;

use App\Models\Produk;
use Illuminate\Database\Seeder;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
    ['GoTPKwWAHM_1797252206.jpeg',  'Tas Anyaman Rotan Senja',        'Rotan',        285000, 'Bu Siti Aminah',  'Tas anyaman rotan halus dengan lapisan vernis hangat dan kancing emas, dianyam tangan selama tiga hari.'],
    ['qLc6hrTE3X_1797252195.jpeg',  'Vas Keramik Obsidian',           'Tanah Liat',   350000, 'Pak Darmawan',    'Vas keramik berglasir hitam pekat dengan aksen garis emas, dibakar pada suhu tinggi.'],
    ['uAOLFTISLQ_1797252183.jpeg',  'Mangkuk Kayu Jati Ukir',         'Kayu Jati',    175000, 'Pak Hendra',      'Mangkuk kayu jati utuh dengan ukiran motif berlian, finishing minyak alami.'],
    ['Ut1QBtIn8e_1797252170.jpeg',  'Gantungan Dinding Makrame',      'Katun',        120000, 'Mbak Laras',      'Makrame katun simpul tangan berwarna gading dengan manik emas, cocok untuk dinding minimalis.'],
    ['8Z5sBkB8k8_1797252155.jpeg',  'Lampu Tidur Bambu Lintang',      'Bambu',        225000, 'Pak Wayan',       'Lampu bambu berlubang pola bintang yang memancarkan cahaya hangat berpola di dinding.'],
    ['kbQ19WZmoR_1797252143.jpeg',  'Dompet Kulit Tempa Klasik',      'Kulit Sapi',   310000, 'Pak Rizal',       'Dompet kulit nabati dijahit tangan dengan kancing kuningan, makin cantik seiring pemakaian.'],
    ['8ab4v3jfVD_1797252129.jpeg',  'Topi Pandan Anyaman Pesisir',    'Pandan',       145000, 'Bu Marni',        'Topi lebar dari daun pandan pilihan dengan pita hitam elegan, ringan dan sejuk dipakai.'],
    ['4OaYito2Z6_1797252113.jpeg',  'Teko Gerabah Tanah Merah',       'Tanah Liat',   265000, 'Pak Darmawan',    'Teko gerabah tanah merah yang menjaga suhu teh tetap hangat, dihiasi pita emas.'],
    ['ErBP54GZ2A_1797252097.jpeg',  'Tatakan Gelas Batok Kelapa',     'Batok Kelapa',  95000, 'Mas Bagas',       'Satu set tatakan gelas dari batok kelapa yang dipoles halus dengan cincin inlay emas.'],
    ['kHt6IYNjQ0_1797252080.jpeg',  'Kotak Perhiasan Kayu Mahoni',    'Kayu Mahoni',  420000, 'Pak Hendra',      'Kotak perhiasan mahoni dengan engsel dan kunci kuningan, bagian dalam dilapisi beludru.'],
    ['mFL1wVQRQt_1797252070.jpeg',  'Kain Tenun Songket Emas',        'Benang Sutra', 890000, 'Bu Ratna',        'Songket sutra bermotif berlian dengan benang emas, ditenun manual selama berminggu-minggu.'],
    ['AazKCpVjc3_1797252059.jpeg',  'Keranjang Piknik Eceng Gondok',  'Eceng Gondok', 195000, 'Bu Yuniarti',     'Keranjang berpenutup dari eceng gondok anyaman rapat dengan tali kulit dan gesper kuningan.'],
    ['Zq9U8r0VGY_1797252048.jpeg',  'Anting Perak Filigri',           'Perak',        475000, 'Pak Made',        'Anting perak 925 dengan teknik filigri khas Bali dan batu merah di tengahnya.'],
    ['x7vBqiLTdm_1797252038.jpeg',  'Cermin Dinding Rotan Matahari',  'Rotan',        540000, 'Bu Siti Aminah',  'Cermin bulat berbingkai rotan berpola sinar matahari, menghadirkan nuansa hangat di ruangan.'],
    ['92LwUfPVVo_1797252026.jpeg',  'Mug Keramik Glasir Emas',        'Keramik',      185000, 'Pak Darmawan',    'Mug keramik hitam doff dengan glasir emas yang menetes artistik, dilengkapi tatakan.'],
];

        foreach ($data as [$gambar, $nama, $bahan, $harga, $pengrajin, $deskripsi]) {
            Produk::create([
                'gambar' => $gambar, 'nama_produk' => $nama, 'bahan' => $bahan,
                'harga' => $harga, 'pengrajin' => $pengrajin, 'deskripsi' => $deskripsi,
            ]);
        }
    }
}
