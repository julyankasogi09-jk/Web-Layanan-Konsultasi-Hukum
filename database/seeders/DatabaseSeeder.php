<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\UserRole;
use App\Models\User;
use App\Models\KategoriKasus;
use App\Models\FormulirKonsultasi;
use App\Models\KontrakKesepakatan;
use App\Models\Pembayaran;
use App\Models\PesanChat;
use App\Models\PaymentSetting;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // =============================================
        // 1. ROLES
        // =============================================
        $roleSekretaris = UserRole::create(['nama_role' => 'sekretaris', 'deskripsi' => 'Admin / Sekretaris Kantor Hukum']);
        $rolePengacara  = UserRole::create(['nama_role' => 'pengacara',  'deskripsi' => 'Advokat / Pengacara Kantor Hukum']);
        $roleKlien      = UserRole::create(['nama_role' => 'klien',      'deskripsi' => 'Klien / Pemohon Layanan Hukum']);

        // =============================================
        // 2. USERS
        // =============================================
        $admin = User::create([
            'role_id'      => $roleSekretaris->id,
            'nama_lengkap' => 'Siti Rahayu, S.H.',
            'username'     => 'admin',
            'email'        => 'admin@ahmadhandoko.law',
            'password'     => Hash::make('password'),
            'no_hp'        => '085211110001',
            'alamat'       => 'Kantor Ahmad Handoko Law Office, Bandar Lampung',
            'is_active'    => true,
        ]);

        $pengacara1 = User::create([
            'role_id'      => $rolePengacara->id,
            'nama_lengkap' => 'Yopi Hendro, S.H., M.H.',
            'username'     => 'pengacara1',
            'email'        => 'yopi@ahmadhandoko.law',
            'password'     => Hash::make('password'),
            'no_hp'        => '085211110002',
            'alamat'       => 'Jl. Raden Intan No.52, Bandar Lampung',
            'is_active'    => true,
        ]);

        $pengacara2 = User::create([
            'role_id'      => $rolePengacara->id,
            'nama_lengkap' => 'Ahmad Handoko, S.H.',
            'username'     => 'pengacara2',
            'email'        => 'handoko@ahmadhandoko.law',
            'password'     => Hash::make('password'),
            'no_hp'        => '085211110003',
            'alamat'       => 'Jl. Pangeran Diponegoro No. 71, Bandar Lampung',
            'is_active'    => true,
        ]);

        // 10 Klien dummy
        $klienData = [
            ['Budi Santoso',         'klien1',   'budi@email.com',       '081234567890', 'Jl. Way Halim No. 12, Bandar Lampung',       'L', '1990-05-15', 'Bandar Lampung', 'Islam',    'Wiraswasta'],
            ['Dewi Kartika',         'klien2',   'dewi@email.com',       '082345678901', 'Jl. Teuku Umar No. 55, Bandar Lampung',      'P', '1995-08-22', 'Metro',          'Kristen',  'Karyawan Swasta'],
            ['Rizky Firmansyah',     'klien3',   'rizky@email.com',      '083456789012', 'Jl. Sultan Agung No. 7, Bandar Lampung',     'L', '1988-03-10', 'Palembang',      'Islam',    'Pegawai Negeri'],
            ['Lestari Ningrum',      'klien4',   'lestari@email.com',    '084567890123', 'Jl. Gatot Subroto No. 20, Bandar Lampung',   'P', '1993-11-30', 'Bandar Lampung', 'Islam',    'Guru'],
            ['Hendra Kusuma',        'klien5',   'hendra@email.com',     '085678901234', 'Jl. Ahmad Yani No. 44, Metro',               'L', '1985-07-19', 'Pringsewu',      'Islam',    'Pengusaha'],
            ['Sari Wulandari',       'klien6',   'sari@email.com',       '086789012345', 'Jl. Imam Bonjol No. 15, Bandar Lampung',     'P', '1997-02-14', 'Bandar Lampung', 'Islam',    'Mahasiswi'],
            ['Agus Prasetyo',        'klien7',   'agus@email.com',       '087890123456', 'Jl. Pangeran Antasari No. 33, Bandar Lampung','L', '1982-09-05', 'Lampung Tengah', 'Islam',    'Petani'],
            ['Maya Anggraini',       'klien8',   'maya@email.com',       '088901234567', 'Jl. Wolter Monginsidi No. 8, Bandar Lampung','P', '1991-04-25', 'Bandar Lampung', 'Katholik', 'Dokter'],
            ['Fandi Oktavian',       'klien9',   'fandi@email.com',      '089012345678', 'Jl. Urip Sumoharjo No. 60, Bandar Lampung',  'L', '1986-12-01', 'Tanggamus',      'Islam',    'Kontraktor'],
            ['Nurul Hidayah',        'klien10',  'nurul@email.com',      '081122334455', 'Jl. Ratu Dibalau No. 5, Bandar Lampung',     'P', '1994-06-18', 'Lampung Selatan','Islam',    'Bidan'],
        ];

        $kliens = [];
        foreach ($klienData as $kd) {
            $kliens[] = User::create([
                'role_id'      => $roleKlien->id,
                'nama_lengkap' => $kd[0],
                'username'     => $kd[1],
                'email'        => $kd[2],
                'password'     => Hash::make('password'),
                'no_hp'        => $kd[3],
                'alamat'       => $kd[4],
                'is_active'    => true,
            ]);
        }

        // =============================================
        // 3. KATEGORI KASUS
        // =============================================
        $pidana    = KategoriKasus::create(['nama_kategori' => 'Hukum Pidana',               'deskripsi' => 'Perkara yang melibatkan tindak kriminal dan pelanggaran hukum pidana.']);
        $perdata   = KategoriKasus::create(['nama_kategori' => 'Hukum Perdata',              'deskripsi' => 'Sengketa antara individu atau badan hukum, warisan, kontrak, dll.']);
        $tun       = KategoriKasus::create(['nama_kategori' => 'Tata Usaha Negara (TUN)',    'deskripsi' => 'Sengketa terkait keputusan pejabat atau badan administrasi negara.']);
        $korporasi = KategoriKasus::create(['nama_kategori' => 'Hukum Perbankan & Korporasi','deskripsi' => 'Sengketa keuangan, perbankan, investasi, dan hukum perusahaan.']);
        $naker     = KategoriKasus::create(['nama_kategori' => 'Hukum Ketenagakerjaan',      'deskripsi' => 'Perselisihan hubungan industrial antara karyawan dan perusahaan.']);

        // =============================================
        // 4. FORMULIR KONSULTASI (20 data dummy)
        // =============================================
        $formulirData = [
            // [klien_idx, pengacara, kategori, bulan, nomor, perkara, status_ver, status_kasus, status_jadwal, tagihan, status_bayar]
            [0, $pengacara1, $perdata,   'NOV', '0001', 'Sengketa tanah warisan dengan tetangga. Sertifikat atas nama almarhum ayah saya diklaim pihak lain berdasarkan girik lama tanpa dasar hukum yang jelas.', 'disetujui', 'dalam_progres', 'dijadwalkan', 2500000, 'menunggu_verifikasi'],
            [1, null,        $naker,     'NOV', '0002', 'PHK sepihak tanpa pesangon setelah 5 tahun bekerja. Perusahaan tidak memberikan hak sesuai UU Ketenagakerjaan No. 13 Tahun 2003.', 'pending', 'baru', 'belum', null, null],
            [0, $pengacara2, $korporasi, 'OKT', '0001', 'Perusahaan saya kesulitan bayar cicilan bank akibat pandemi. Butuh bantuan restrukturisasi utang dan negosiasi dengan pihak kreditur.', 'disetujui', 'selesai', 'selesai', 5000000, 'lunas'],
            [2, $pengacara1, $pidana,    'OKT', '0002', 'Saya menjadi korban penipuan jual beli online senilai Rp 25 juta. Pelaku tidak dapat dihubungi setelah transfer dilakukan.', 'disetujui', 'dalam_progres', 'dijadwalkan', 1500000, 'lunas'],
            [3, $pengacara2, $perdata,   'OKT', '0003', 'Warisan rumah orang tua disengketakan oleh saudara kandung. Saya memerlukan bantuan pembagian warisan secara hukum yang adil.', 'disetujui', 'dalam_progres', 'selesai', 3000000, 'menunggu_verifikasi'],
            [4, $pengacara1, $korporasi, 'SEP', '0001', 'Mitra bisnis membawa kabur modal usaha bersama senilai Rp 150 juta. Tidak ada itikad baik untuk mengembalikan meski sudah ditegur berkali-kali.', 'disetujui', 'selesai', 'selesai', 7500000, 'lunas'],
            [5, null,        $tun,       'SEP', '0002', 'Izin usaha saya dicabut secara sepihak oleh Dinas Perindustrian tanpa pemberitahuan dan tanpa alasan yang jelas. Usaha saya terpaksa tutup.', 'pending', 'baru', 'belum', null, null],
            [6, $pengacara2, $naker,     'SEP', '0003', 'Upah saya tidak dibayar selama 3 bulan oleh perusahaan garmen tempat saya bekerja. HRD selalu berdalih menunggu investor baru.', 'disetujui', 'dalam_progres', 'dijadwalkan', 1000000, 'lunas'],
            [7, $pengacara1, $perdata,   'AGU', '0001', 'Kontraktor pembangunan rumah saya kabur setelah menerima DP 60% senilai Rp 80 juta. Pekerjaan baru selesai 20% dan kualitas sangat buruk.', 'disetujui', 'dalam_progres', 'selesai', 4000000, 'menunggu_verifikasi'],
            [8, $pengacara2, $pidana,    'AGU', '0002', 'Saya difitnah melakukan penggelapan dana oleh mantan rekan kerja. Saya memerlukan pembelaan hukum untuk membersihkan nama baik saya.', 'disetujui', 'dalam_progres', 'dijadwalkan', 3500000, 'lunas'],
            [9, null,        $perdata,   'AGU', '0003', 'Perjanjian sewa tanah dilanggar sepihak oleh pemilik lahan. Saya sudah menyewa selama 3 tahun namun diusir sebelum kontrak berakhir.', 'ditolak', 'baru', 'belum', null, null],
            [0, $pengacara1, $tun,       'JUL', '0001', 'Sertifikat tanah saya bermasalah di BPN karena tumpang tindih dengan sertifikat orang lain di kawasan yang sama. Perlu penyelesaian melalui jalur hukum.', 'disetujui', 'selesai', 'selesai', 2000000, 'lunas'],
            [1, $pengacara2, $korporasi, 'JUL', '0002', 'Perusahaan saya dipailitkan oleh kreditor padahal masih mampu bayar hutang secara bertahap. Saya memerlukan bantuan mengajukan PKPU.', 'disetujui', 'dalam_progres', 'dijadwalkan', 10000000, 'menunggu_verifikasi'],
            [2, $pengacara1, $naker,     'JUN', '0001', 'Perusahaan memotong gaji saya secara ilegal dengan dalih denda keterlambatan. Total potongan mencapai Rp 5 juta tanpa persetujuan saya.', 'disetujui', 'selesai', 'selesai', 1200000, 'lunas'],
            [3, null,        $pidana,    'JUN', '0002', 'Anak saya menjadi korban perundungan dan penganiayaan di sekolah. Pihak sekolah menutup-nutupi kasus ini. Saya ingin menempuh jalur hukum.', 'pending', 'baru', 'belum', null, null],
            [4, $pengacara2, $perdata,   'MEI', '0001', 'Hutang piutang dengan teman tidak dilunasi meski sudah ada surat perjanjian bermaterai senilai Rp 50 juta sejak 2 tahun lalu.', 'disetujui', 'selesai', 'selesai', 2500000, 'lunas'],
            [5, $pengacara1, $korporasi, 'MEI', '0002', 'Hak paten produk saya digunakan tanpa izin oleh perusahaan kompetitor. Mereka menjual produk serupa dengan merek yang hampir identik.', 'disetujui', 'dalam_progres', 'selesai', 8000000, 'menunggu_verifikasi'],
            [6, $pengacara2, $pidana,    'APR', '0001', 'Rumah saya dibobol pencuri dan kerugian mencapai Rp 30 juta. Saya memerlukan pendampingan hukum dalam proses pelaporan dan sidang.', 'disetujui', 'selesai', 'selesai', 1500000, 'lunas'],
            [7, null,        $tun,       'APR', '0002', 'Izin mendirikan bangunan (IMB) rumah saya ditolak tanpa alasan jelas padahal semua persyaratan sudah lengkap sesuai ketentuan yang berlaku.', 'pending', 'baru', 'belum', null, null],
            [8, $pengacara1, $naker,     'MAR', '0001', 'Saya di-PHK massal bersama 50 rekan kerja lainnya. Perusahaan hanya memberi pesangon 1 bulan gaji, jauh di bawah ketentuan UU Ketenagakerjaan.', 'disetujui', 'selesai', 'selesai', 3000000, 'lunas'],
        ];

        $bulanMap = [
            'NOV' => '11', 'OKT' => '10', 'SEP' => '09', 'AGU' => '08',
            'JUL' => '07', 'JUN' => '06', 'MEI' => '05', 'APR' => '04',
            'MAR' => '03',
        ];

        $formulirs = [];
        foreach ($formulirData as $i => $fd) {
            $bln = $fd[4] === '0001' ? '01' : ($fd[4] === '0002' ? '02' : '03');
            $year = 2026;
            $bulanNum = $bulanMap[$fd[3]];
            $jadwalDate = \Carbon\Carbon::create($year, $bulanNum, rand(5, 25), 9, 0, 0);

            $f = FormulirKonsultasi::create([
                'no_permohonan'          => "REG/{$year}/{$fd[3]}/{$fd[4]}",
                'klien_id'               => $kliens[$fd[0]]->id,
                'pengacara_id'           => $fd[1] ? $fd[1]->id : null,
                'kategori_id'            => $fd[2]->id,
                'tempat_lahir'           => $klienData[$fd[0]][7],
                'tgl_lahir'              => $klienData[$fd[0]][6],
                'jenis_kelamin'          => $klienData[$fd[0]][5],
                'agama'                  => $klienData[$fd[0]][8],
                'pekerjaan'              => $klienData[$fd[0]][9],
                'uraian_singkat_perkara' => $fd[5],
                'status_verifikasi'      => $fd[6],
                'status_kasus'           => $fd[7],
                'status_jadwal_temu'     => $fd[8],
                'tgl_waktu_jadwal_temu'  => in_array($fd[8], ['dijadwalkan', 'selesai']) ? $jadwalDate : null,
                'catatan_jadwal_temu'    => in_array($fd[8], ['dijadwalkan', 'selesai']) ? 'Ruang Konsultasi Lt. 1, Kantor Ahmad Handoko Law Office' : null,
                'created_at'             => \Carbon\Carbon::create($year, $bulanNum, 1),
                'updated_at'             => \Carbon\Carbon::create($year, $bulanNum, 3),
            ]);

            $formulirs[] = $f;

            // Pembayaran
            if ($fd[9] !== null) {
                Pembayaran::create([
                    'formulir_id'    => $f->id,
                    'jumlah_tagihan' => $fd[9],
                    'keterangan'     => 'Biaya administrasi dan pendampingan hukum kasus ' . $fd[2]->nama_kategori,
                    'status'         => $fd[10],
                    'created_at'     => \Carbon\Carbon::create($year, $bulanNum, 5),
                    'updated_at'     => \Carbon\Carbon::create($year, $bulanNum, 7),
                ]);
            }
        }

        // =============================================
        // 5. PESAN CHAT (untuk kasus yang sudah ada pengacara)
        // =============================================
        $chatData = [
            [0, 'Selamat pagi Pak, apakah ada perkembangan terbaru mengenai kasus sengketa tanah saya?'],
            [0, 'Selamat pagi Pak Budi. Kami sedang menyiapkan surat gugatan. Mohon bawa sertifikat tanah asli saat pertemuan.'],
            [2, 'Pak pengacara, saya ingin tanya apakah proses kasus penipuan online saya sudah masuk ke tahap penyidikan?'],
            [2, 'Sudah Pak Rizky, laporan sudah diterima polisi. Kami menunggu jadwal BAP dari penyidik.'],
            [3, 'Bu pengacara, bagaimana perkembangan kasus warisan saya? Apakah sudah ada titik terang?'],
            [3, 'Proses mediasi dengan saudara Ibu sudah dilakukan. Minggu depan kita jadwalkan pertemuan untuk membahas hasil mediasi.'],
            [5, 'Alhamdulillah kasus modal usaha saya sudah selesai. Terima kasih banyak Pak Pengacara!'],
            [5, 'Sama-sama Pak Hendra. Senang dapat membantu. Semoga usaha Bapak semakin berkembang.'],
            [7, 'Pak pengacara, kontraktor saya masih tidak bisa dihubungi. Apa langkah hukum yang bisa diambil?'],
            [7, 'Kita bisa tempuh jalur gugatan perdata sekaligus laporan pidana penipuan. Saya akan siapkan dokumennya.'],
            [8, 'Terima kasih Pak Ahmad atas pembelaannya. Nama baik saya sudah dipulihkan.'],
            [8, 'Alhamdulillah, keadilan ditegakkan. Jangan ragu hubungi kami jika ada kebutuhan hukum lain.'],
            [11, 'Bagaimana kelanjutan kasus tumpang tindih sertifikat tanah saya? Sudah ada keputusan dari BPN?'],
            [11, 'BPN sudah mengeluarkan keputusan Pak Budi. Sertifikat Bapak dinyatakan sah. Selamat!'],
            [13, 'Pak pengacara, perusahaan sudah bersedia mengembalikan potongan gaji saya. Kasusnya bisa diselesaikan secara damai?'],
            [13, 'Bisa Pak Rizky. Kita buat akta perdamaian agar memiliki kekuatan hukum mengikat.'],
        ];

        $chatMessages = [
            [0, 0, false], // formulir_idx, klien_idx (0=klien), is_pengacara
            [0, 0, true],
            [3, 2, false],
            [3, 2, true],
            [4, 3, false],
            [4, 3, true],
            [5, 4, false],
            [5, 4, true],
            [7, 7, false],
            [7, 7, true],
            [8, 8, false],
            [8, 8, true],
            [11, 0, false],
            [11, 0, true],
            [13, 2, false],
            [13, 2, true],
        ];

        foreach ($chatMessages as $i => $cm) {
            $fIdx = $cm[0];
            $kIdx = $cm[1];
            $isPengacara = $cm[2];
            if (!isset($formulirs[$fIdx])) continue;
            $pengId = $formulirs[$fIdx]->pengacara_id;
            if (!$pengId && $isPengacara) continue;

            PesanChat::create([
                'formulir_id' => $formulirs[$fIdx]->id,
                'pengirim_id' => $isPengacara ? $pengId : $kliens[$kIdx]->id,
                'pesan'       => $chatData[$i][1],
                'is_read'     => true,
            ]);
        }

        // =============================================
        // 6. PAYMENT SETTINGS
        // =============================================
        PaymentSetting::updateOrCreate(
            ['key' => 'qris_string'],
            ['value' => '00020101021126570011ID.DANA.WWW011893600915303528334202090352833420303UMI51440014ID.CO.QRIS.WWW0215ID10265991689230303UMI5204561153033605802ID5912Julyan Store6015KABUPATEN LAMPU61053438663043C8F']
        );
        PaymentSetting::updateOrCreate(
            ['key' => 'merchant_name'],
            ['value' => 'Ahmad Handoko Law Office']
        );
        PaymentSetting::updateOrCreate(
            ['key' => 'payment_instructions'],
            ['value' => 'Scan QR Code menggunakan aplikasi DANA, GoPay, OVO, ShopeePay, BRI, BCA, Mandiri, atau e-wallet/bank lain yang mendukung QRIS.']
        );
    }
}
