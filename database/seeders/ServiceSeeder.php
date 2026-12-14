<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'name' => 'Cleaning Kamar Standar',
                'category' => 'Cleaning Kamar',
                'price' => 35000,
                'duration' => 60,
                'image' => 'images/services/cleaning-kamar-standar.svg',
                'description' => 'Pembersihan rutin kamar kos atau asrama agar selalu nyaman untuk belajar dan beristirahat. Mencakup penyapuan, pengepelan lantai, mengelap meja belajar, dan merapikan area kamar.',
                'includes' => [
                    'Menyapu dan mengepel seluruh lantai kamar dengan cairan disinfektan',
                    'Mengelap debu meja belajar, lemari, dan permukaan rak',
                    'Merapikan tempat tidur dan bantal',
                    'Mengosongkan dan membuang sampah kamar',
                ],
            ],
            [
                'name' => 'Deep Cleaning Kamar',
                'category' => 'Deep Cleaning',
                'price' => 65000,
                'duration' => 120,
                'image' => 'images/services/deep-cleaning-kamar.svg',
                'description' => 'Pembersihan menyeluruh sampai ke kolong tempat tidur, sudut dinding, ventilasi, dan sela furnitur untuk kamar bebas debu dan alergen.',
                'includes' => [
                    'Vacuum dan pembersihan debu di kolong kasur serta belakang lemari',
                    'Membersihkan sarang laba-laba, kisi AC/kipas, dan ventilasi udara',
                    'Mengelap pintu, saklar lampu, dan jendela bagian dalam',
                    'Pengepelan ganda dengan cairan anti-bakteri',
                ],
            ],
            [
                'name' => 'Cleaning Kamar Mandi',
                'category' => 'Cleaning Kamar Mandi',
                'price' => 30000,
                'duration' => 45,
                'image' => 'images/services/cleaning-kamar-mandi.svg',
                'description' => 'Perawatan kebersihan kamar mandi kos secara higienis untuk menghilangkan kerak air, lumut, dan bau tak sedap.',
                'includes' => [
                    'Menyikat lantai dan dinding keramik kamar mandi',
                    'Membersihkan kloset, wastafel, ember, dan gayung',
                    'Pembersihan kerak ringan pada keran dan shower',
                    'Penyemprotan disinfektan dan pewangi kamar mandi',
                ],
            ],
            [
                'name' => 'Cleaning Dapur',
                'category' => 'Cleaning Dapur',
                'price' => 40000,
                'duration' => 60,
                'image' => 'images/services/cleaning-dapur.svg',
                'description' => 'Layanan pembersihan dapur kos/kontrakan untuk mengangkat noda minyak membandel pada kompor, sink, dan area memasak.',
                'includes' => [
                    'Membersihkan kompor, tungku, dan percikan minyak di dinding dapur',
                    'Menyikat dan membilas bak cuci piring (sink)',
                    'Mengelap meja persiapan makanan dan bagian luar kabinet',
                    'Menyapu, mengepel lantai dapur, dan membuang sampah organik',
                ],
            ],
            [
                'name' => 'Cleaning Lantai',
                'category' => 'Cleaning Kamar',
                'price' => 25000,
                'duration' => 40,
                'image' => 'images/services/cleaning-lantai.svg',
                'description' => 'Fokus menyapu, vacuum debu halus, dan mengepel lantai kamar atau koridor hingga kesat, bersih, dan harum.',
                'includes' => [
                    'Menyapu dan mengangkat debu halus di seluruh permukaan lantai',
                    'Menghilangkan noda lengket pada lantai keramik atau vinyl',
                    'Mengepel dengan cairan pembersih lantai ramah lingkungan',
                    'Pengeringan cepat agar lantai tidak licin',
                ],
            ],
            [
                'name' => 'Cleaning Kaca dan Jendela',
                'category' => 'Cleaning Kamar',
                'price' => 25000,
                'duration' => 45,
                'image' => 'images/services/cleaning-kaca.svg',
                'description' => 'Membuat kaca jendela, cermin kamar, dan kusen kembali bening bebas noda sidik jari dan debu jalanan.',
                'includes' => [
                    'Pembersihan kaca jendela sisi dalam dan permukaan luar terjangkau',
                    'Pembersihan cermin rias/lemari tanpa bekas goresan',
                    'Mengelap kusen, rel jendela, dan teralis dari debu menumpuk',
                    'Finishing cairan anti-embun dan pengkilap kaca',
                ],
            ],
            [
                'name' => 'Cuci dan Lipat Pakaian',
                'category' => 'Laundry',
                'price' => 20000,
                'duration' => 90,
                'image' => 'images/services/cuci-lipat-pakaian.svg',
                'description' => 'Solusi praktis mahasiswa sibuk kuliah: pakaian dicuci bersih, dikeringkan higienis, dan dilipat rapi siap masuk lemari (maks. 5 kg).',
                'includes' => [
                    'Pemisahan pakaian putih dan berwarna sebelum pencucian',
                    'Pencucian dengan deterjen dan pelembut anti-apek',
                    'Pengeringan menyeluruh menggunakan mesin higienis',
                    'Pelipatan rapi dan pengemasan per jenis pakaian',
                ],
            ],
            [
                'name' => 'Ganti Sprei dan Merapikan Kasur',
                'category' => 'Cleaning Kamar',
                'price' => 20000,
                'duration' => 30,
                'image' => 'images/services/ganti-sprei.svg',
                'description' => 'Layanan cepat mengganti sprei, sarung bantal, sarung guling, serta menata tempat tidur agar kembali rapi dan segar.',
                'includes' => [
                    'Melepas sprei lama dan membersihkan permukaan kasur dari debu',
                    'Memasang sprei baru, sarung bantal, dan sarung guling dengan rapi',
                    'Menata selimut dan bantal secara simetris',
                    'Penyemprotan fabric mist segar pada area tempat tidur',
                ],
            ],
            [
                'name' => 'Cleaning Sofa',
                'category' => 'Deep Cleaning',
                'price' => 45000,
                'duration' => 60,
                'image' => 'images/services/cleaning-sofa.svg',
                'description' => 'Penyedotan debu mendalam dan pembersihan noda ringan pada sofa kamar atau ruang santai kos agar bersih dan nyaman.',
                'includes' => [
                    'Dry vacuum menyeluruh pada dudukan, sandaran, dan lipatan sofa',
                    'Spot cleaning untuk noda ringan pada kain pelapis',
                    'Pembersihan bantal sofa dan area bawah sofa',
                    'Deodorizing anti-bau apek dan bakteri',
                ],
            ],
            [
                'name' => 'Cleaning Kasur',
                'category' => 'Deep Cleaning',
                'price' => 45000,
                'duration' => 60,
                'image' => 'images/services/cleaning-kasur.svg',
                'description' => 'Sedot tungau (hydro-vacuum/dry vacuum) dan sanitasi kasur kos untuk kualitas tidur lebih sehat dan bebas gatal.',
                'includes' => [
                    'Penyedotan debu halus, sel kulit mati, dan tungau di kedua sisi kasur',
                    'Pembersihan noda ringan di permukaan matras',
                    'Sanitasi UV/disinfektan ringan aman untuk kulit',
                    'Pemasangan kembali pelindung kasur dengan rapi',
                ],
            ],
            [
                'name' => 'Cleaning Area Bersama',
                'category' => 'Cleaning Area Bersama',
                'price' => 55000,
                'duration' => 90,
                'image' => 'images/services/cleaning-area-bersama.svg',
                'description' => 'Menjaga kebersihan ruang tamu, ruang diskusi, pantry bersama, dan lorong kos agar nyaman digunakan seluruh penghuni.',
                'includes' => [
                    'Menyapu dan mengepel area ruang tamu, korong, dan ruang belajar',
                    'Mengelap meja bersama, rak sepatu, dan dispenser area umum',
                    'Membersihkan kaca pintu utama dan pegangan tangga',
                    'Mengumpulkan sampah bersama ke tempat pembuangan',
                ],
            ],
            [
                'name' => 'Paket Cleaning Kos Lengkap',
                'category' => 'Deep Cleaning',
                'price' => 85000,
                'duration' => 150,
                'image' => 'images/services/paket-kos-lengkap.svg',
                'description' => 'Paket bundling favorit mahasiswa Telkom University: kebersihan kamar tidur, kamar mandi dalam, kaca jendela, dan ganti sprei sekaligus.',
                'includes' => [
                    'Cleaning kamar menyeluruh termasuk kolong dan sudut kamar',
                    'Pembersihan lengkap kamar mandi dalam (keramik, kloset, wastafel)',
                    'Pembersihan kaca jendela, cermin, dan meja belajar',
                    'Merapikan tempat tidur / ganti sprei serta pewangi ruangan',
                ],
            ],
            [
                'name' => 'Move In / Move Out Cleaning',
                'category' => 'Deep Cleaning',
                'price' => 100000,
                'duration' => 180,
                'image' => 'images/services/move-in-out.svg',
                'description' => 'Pembersihan total khusus untuk mahasiswa yang baru masuk kamar kos baru atau akan pindahan agar kamar siap huni atau siap serah terima.',
                'includes' => [
                    'Pembersihan menyeluruh lemari bagian dalam & luar sebelum diisi barang',
                    'Deep cleaning lantai, dinding terjangkau, jendela, dan ventilasi',
                    'Pembersihan total kamar mandi dan area balkon/jemuran',
                    'Disinfeksi total agar kamar higienis siap ditempati',
                ],
            ],
            [
                'name' => 'Cleaning Furniture',
                'category' => 'Cleaning Kamar',
                'price' => 30000,
                'duration' => 45,
                'image' => 'images/services/cleaning-furniture.svg',
                'description' => 'Pembersihan detail untuk lemari pakaian, meja belajar, rak buku, kursi kerja, dan perabotan kayu/plastik di kamar kos.',
                'includes' => [
                    'Mengelap debu dan noda pada permukaan meja belajar dan kursi',
                    'Membersihkan bagian luar dan sela rak buku atau laci',
                    'Perawatan permukaan kayu/HPL dengan cairan pembersih lembut',
                    'Penataan ringan alat tulis dan buku di atas meja',
                ],
            ],
            [
                'name' => 'Premium Deep Cleaning',
                'category' => 'Deep Cleaning',
                'price' => 150000,
                'duration' => 240,
                'image' => 'images/services/premium-deep-cleaning.svg',
                'description' => 'Layanan paripurna untuk apartemen studio atau kamar kos ukuran besar. Menggabungkan deep cleaning ruangan, kamar mandi, kasur/sofa, dan sanitasi total.',
                'includes' => [
                    'Pembersihan intensif seluruh ruangan, sudut tersembunyi, dan plafon terjangkau',
                    'Deep cleaning kamar mandi dan pantry/dapur mini bebas kerak',
                    'Vacuum mendalam kasur/sofa dan pembersihan seluruh kaca & furnitur',
                    'Sterilisasi menyeluruh dan inspeksi akhir detail oleh petugas senior',
                ],
            ],
            [
                'name' => 'Cleaning Kamar Asrama',
                'category' => 'Cleaning Kamar',
                'price' => 40000,
                'duration' => 75,
                'image' => 'images/services/cleaning-kamar-standar.svg',
                'description' => 'Pembersihan kamar asrama berukuran standar dengan pencucian lantai, pengelapan furnitur, dan penataan tempat tidur.',
                'includes' => [
                    'Menyapu dan mengepel lantai kamar asrama',
                    'Mengelap meja, kursi, lemari, dan jendela',
                    'Merapikan tempat tidur dan menyemprot pewangi',
                    'Mengosongkan tempat sampah',
                ],
            ],
            [
                'name' => 'Cleaning Balkon',
                'category' => 'Cleaning Area Bersama',
                'price' => 30000,
                'duration' => 45,
                'image' => 'images/services/cleaning-area-bersama.svg',
                'description' => 'Pembersihan balkon kos atau area jemuran, termasuk lantai, pagar, kaca, dan rak jemuran.',
                'includes' => [
                    'Menyapu dan mengepel lantai balkon',
                    'Membersihkan pagar, rak jemuran, dan kusen',
                    'Mengelap kaca jendela yang terjangkau',
                    'Membuang sampah dan membersihkan drainase',
                ],
            ],
            [
                'name' => 'Sanitasi dan Disinfeksi Ruangan',
                'category' => 'Sanitasi',
                'price' => 50000,
                'duration' => 60,
                'image' => 'images/services/premium-deep-cleaning.svg',
                'description' => 'Sterilisasi permukaan kamar menggunakan disinfektan aman untuk mengurangi bakteri, virus, dan bau tidak sedap.',
                'includes' => [
                    'Disinfeksi gagang pintu, saklar, meja, dan kursi',
                    'Sanitasi permukaan tempat tidur dan furnitur',
                    'Penyemprotan disinfektan pada sudut ruangan',
                    'Penerapan protokol penggunaan cairan sanitasi aman',
                ],
            ],
        ];

        foreach ($services as $item) {
            $slug = Str::slug($item['name']);
            Service::updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $item['name'],
                    'slug' => $slug,
                    'description' => $item['description'],
                    'includes' => $item['includes'],
                    'price' => $item['price'],
                    'duration' => $item['duration'],
                    'category' => $item['category'],
                    'image' => $item['image'],
                    'status' => true,
                ]
            );
        }
    }
}
