<?php

namespace Database\Seeders;

use App\Models\Produk;
use Illuminate\Database\Seeder;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['produk1.jpg',  'Tas Anyaman Rotan Senja',        'Rotan',        285000, 'Bu Siti Aminah',  'Tas anyaman rotan halus dengan lapisan vernis hangat dan kancing emas, dianyam tangan selama tiga hari.'],
            ['produk2.jpg',  'Vas Keramik Obsidian',           'Tanah Liat',   350000, 'Pak Darmawan',    'Vas keramik berglasir hitam pekat dengan aksen garis emas, dibakar pada suhu tinggi.'],
            ['produk3.jpg',  'Mangkuk Kayu Jati Ukir',         'Kayu Jati',    175000, 'Pak Hendra',      'Mangkuk kayu jati utuh dengan ukiran motif berlian, finishing minyak alami.'],
            ['produk4.jpg',  'Gantungan Dinding Makrame',      'Katun',        120000, 'Mbak Laras',      'Makrame katun simpul tangan berwarna gading dengan manik emas, cocok untuk dinding minimalis.'],
            ['produk5.jpg',  'Lampu Tidur Bambu Lintang',      'Bambu',        225000, 'Pak Wayan',       'Lampu bambu berlubang pola bintang yang memancarkan cahaya hangat berpola di dinding.'],
            ['produk6.jpg',  'Dompet Kulit Tempa Klasik',      'Kulit Sapi',   310000, 'Pak Rizal',       'Dompet kulit nabati dijahit tangan dengan kancing kuningan, makin cantik seiring pemakaian.'],
            ['produk7.jpg',  'Topi Pandan Anyaman Pesisir',    'Pandan',       145000, 'Bu Marni',        'Topi lebar dari daun pandan pilihan dengan pita hitam elegan, ringan dan sejuk dipakai.'],
            ['produk8.jpg',  'Teko Gerabah Tanah Merah',       'Tanah Liat',   265000, 'Pak Darmawan',    'Teko gerabah tanah merah yang menjaga suhu teh tetap hangat, dihiasi pita emas.'],
            ['produk9.jpg',  'Tatakan Gelas Batok Kelapa',     'Batok Kelapa',  95000, 'Mas Bagas',       'Satu set tatakan gelas dari batok kelapa yang dipoles halus dengan cincin inlay emas.'],
            ['produk10.jpg', 'Kotak Perhiasan Kayu Mahoni',    'Kayu Mahoni',  420000, 'Pak Hendra',      'Kotak perhiasan mahoni dengan engsel dan kunci kuningan, bagian dalam dilapisi beludru.'],
            ['produk11.jpg', 'Kain Tenun Songket Emas',        'Benang Sutra', 890000, 'Bu Ratna',        'Songket sutra bermotif berlian dengan benang emas, ditenun manual selama berminggu-minggu.'],
            ['produk12.jpg', 'Keranjang Piknik Eceng Gondok',  'Eceng Gondok', 195000, 'Bu Yuniarti',     'Keranjang berpenutup dari eceng gondok anyaman rapat dengan tali kulit dan gesper kuningan.'],
            ['produk13.jpg', 'Anting Perak Filigri',           'Perak',        475000, 'Pak Made',        'Anting perak 925 dengan teknik filigri khas Bali dan batu merah di tengahnya.'],
            ['produk14.jpg', 'Cermin Dinding Rotan Matahari',  'Rotan',        540000, 'Bu Siti Aminah',  'Cermin bulat berbingkai rotan berpola sinar matahari, menghadirkan nuansa hangat di ruangan.'],
            ['produk15.jpg', 'Mug Keramik Glasir Emas',        'Keramik',      185000, 'Pak Darmawan',    'Mug keramik hitam doff dengan glasir emas yang menetes artistik, dilengkapi tatakan.'],
        ];

        foreach ($data as [$gambar, $nama, $bahan, $harga, $pengrajin, $deskripsi]) {
            Produk::create([
                'gambar' => $gambar, 'nama_produk' => $nama, 'bahan' => $bahan,
                'harga' => $harga, 'pengrajin' => $pengrajin, 'deskripsi' => $deskripsi,
            ]);
        }
    }
}
