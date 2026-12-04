<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FaqSeeder extends Seeder
{
    public function run(): void
    {
        $sekarang = now();

        $faqs = [
            [
                'pertanyaan' => 'Apakah mahasiswa dapat mengajukan pindah kelas?',
                'jawaban' => 'Mahasiswa dapat mengajukan pindah kelas. Mahasiswa dapat menghubungi admin Program Studi masing-masing untuk memperoleh informasi dan arahan mengenai proses pindah kelas.',
                'id_unit' => 1,
                'status' => 'aktif',
            ],
            [
                'pertanyaan' => 'Apakah mahasiswa dapat mengajukan pindah program studi?',
                'jawaban' => 'Mahasiswa dapat mengajukan pindah program studi. Mahasiswa dapat datang atau menghubungi bagian Akademik di Gedung AW untuk memperoleh informasi lebih lanjut mengenai prosedur dan pelayanan yang berlaku.',
                'id_unit' => 1,
                'status' => 'aktif',
            ],
            [
                'pertanyaan' => 'Di mana saya bisa mendapatkan informasi mengenai wisuda, seperti jadwal pelaksanaan, pendaftaran, persyaratan, biaya, dan undangan?',
                'jawaban' => 'Seluruh informasi mengenai wisuda bisa diakses di laman alumni.polinema.ac.id.',
                'id_unit' => 1,
                'status' => 'aktif',
            ],
            [
                'pertanyaan' => 'Apakah wisudawan bisa mengikuti secara daring (online)?',
                'jawaban' => 'Saat ini wisuda hanya dilakukan secara luring (offline) dan belum tersedia mengikuti wisuda secara daring (online).',
                'id_unit' => 1,
                'status' => 'aktif',
            ],
            [
                'pertanyaan' => 'Apakah kampus menyediakan dokumentasi atau foto saat wisuda?',
                'jawaban' => 'Dokumentasi wisuda tersedia dalam bentuk foto fisik dan dapat diambil di bagian Akademik di Gedung AW setelah pelaksanaan wisuda.',
                'id_unit' => 1,
                'status' => 'aktif',
            ],
            [
                'pertanyaan' => 'Apakah mahasiswa menerima ijazah dan transkrip nilai pada hari pelaksanaan wisuda?',
                'jawaban' => 'Bagi mahasiswa yang sudah menyelesaikan seluruh tanggungan, maka dapat menerima ijazah dan transkrip nilai pada hari pelaksanaan wisuda. Ijazah digital juga dapat diakses melalui laman alumni.polinema.ac.id.',
                'id_unit' => 1,
                'status' => 'aktif',
            ],
            [
                'pertanyaan' => 'Apakah proses pengurusan surat-surat layanan dapat dilakukan secara daring (online)?',
                'jawaban' => 'Terdapat beberapa layanan yang dapat dilakukan secara daring (online) melalui laman resmi Polinema seperti polinema.ac.id dan siakad.polinema.ac.id. Namun, untuk dokumen yang membutuhkan pengisian formulir dan tanda tangan, maka proses masih dilakukan secara luring (offline).',
                'id_unit' => 1,
                'status' => 'aktif',
            ],
            [
                'pertanyaan' => 'Berapa lama proses pengajuan surat-surat layanan?',
                'jawaban' => 'Estimasi proses pengajuan surat-surat layanan sekitar 2 (dua) hingga 5 (lima) hari kerja. Waktu penyelesaian dapat berbeda-beda bergantung pada jenis surat, kelengkapan persyaratan, dan proses verifikasi.',
                'id_unit' => 1,
                'status' => 'aktif',
            ],
            [
                'pertanyaan' => 'Apakah Polinema menyediakan beasiswa dan beasiswa apa saja yang tersedia?',
                'jawaban' => 'Polinema menyediakan beasiswa dan informasi lengkap mengenai beasiswa yang tersedia dapat diakses pada laman beasiswa.polinema.ac.id.',
                'id_unit' => 2,
                'status' => 'aktif',
            ],
            [
                'pertanyaan' => 'Di mana saya bisa mendapatkan informasi lengkap mengenai beasiswa yang tersedia di Polinema?',
                'jawaban' => 'Segala informasi mengenai beasiswa, mulai dari pendaftaran, persyaratan, dan prosedur dapat diakses pada laman beasiswa.polinema.ac.id.',
                'id_unit' => 2,
                'status' => 'aktif',
            ],
            [
                'pertanyaan' => 'Apakah mahasiswa baru bisa mendaftar beasiswa?',
                'jawaban' => 'Beasiswa yang bisa didapat oleh mahasiswa baru hanya KIP-K (Kartu Indonesia Pintar - Kuliah). Selain itu, mahasiswa bisa mendaftar beasiswa mulai semester 2 (dua), karena umumnya membutuhkan syarat IPK, keaktifan organisasi, atau prestasi yang diraih selama kuliah.',
                'id_unit' => 2,
                'status' => 'aktif',
            ],
            [
                'pertanyaan' => 'Apakah mahasiswa Polinema bisa mendaftar KIP-K?',
                'jawaban' => 'Pendaftaran KIP-K hanya bisa dilakukan pada tahun terakhir SMA/MA/SMK atau sebelum masuk Polinema. Pengecualian hanya untuk pergantian penerima, dengan syarat tahun angkatan dan jenjang yang sama.',
                'id_unit' => 2,
                'status' => 'aktif',
            ],
            [
                'pertanyaan' => 'Apakah prestasi yang diperoleh ketika SMA dapat menjadi bahan pertimbangan saat mendaftar beasiswa di Polinema?',
                'jawaban' => 'Prestasi yang diperoleh ketika SMA dapat digunakan saat mendaftar di Polinema. Sedangkan ketika mendaftar beasiswa di Polinema, hal yang dipertimbangkan adalah prestasi dan keaktifan organisasi ketika berkuliah di Polinema.',
                'id_unit' => 2,
                'status' => 'aktif',
            ],
            [
                'pertanyaan' => 'Apa itu layanan tracer study dan di mana saya bisa mendapatkan informasi lengkap mengenai layanan tracer study?',
                'jawaban' => 'Tracer study merupakan layanan penelusuran alumni Polinema dan informasi lengkap dapat diakses di laman alumni.polinema.ac.id.',
                'id_unit' => 2,
                'status' => 'aktif',
            ],
            [
                'pertanyaan' => 'Organisasi apa saja yang bisa diikuti mahasiswa selama berkuliah di Polinema?',
                'jawaban' => 'Polinema menyediakan 14 UKM (Unit Kegiatan Mahasiswa), 7 HMJ (Himpunan Mahasiswa Jurusan), dan 2 Lembaga Tinggi (BEM dan DPK) yang bisa diikuti oleh mahasiswa selama berkuliah di Polinema.',
                'id_unit' => 2,
                'status' => 'aktif',
            ],
            [
                'pertanyaan' => 'Apakah ada program untuk mengembangkan kompetensi mahasiswa?',
                'jawaban' => 'Program pengembangan kompetensi mahasiswa di Polinema terdiri dari Mapres (penghargaan bagi mahasiswa berprestasi), pengembangan Soft Skill (melalui seminar dan webinar), program Kepemimpinan, dan PKM (Program Kreativitas Mahasiswa).',
                'id_unit' => 2,
                'status' => 'aktif',
            ],
            [
                'pertanyaan' => 'Apakah sekolah dapat memilih tanggal kunjungan ke Polinema?',
                'jawaban' => 'Sekolah dapat mengajukan tanggal kunjungan sesuai kebutuhan dengan mencantumkan dalam surat permohonan. Pelaksanaan tetap menyesuaikan dengan ketersediaan jadwal Polinema.',
                'id_unit' => 3,
                'status' => 'aktif',
            ],
            [
                'pertanyaan' => 'Apakah jadwal kunjungan dapat diubah?',
                'jawaban' => 'Sekolah dapat melakukan pengubahan jadwal kunjungan dengan melakukan konfirmasi ke bagian Humas Polinema atau mengirim pesan ke nomor WhatsApp Center Polinema. Jadwal pengganti belum dapat dilaksanakan pada tanggal yang diinginkan menyesuaikan ketersediaan jadwal Polinema.',
                'id_unit' => 3,
                'status' => 'aktif',
            ],
            [
                'pertanyaan' => 'Ke mana surat permohonan kunjungan harus dikirimkan?',
                'jawaban' => 'Surat permohonan kunjungan dapat dikirim ke nomor WhatsApp Center Polinema, email resmi Polinema, atau diserahkan langsung ke Gedung AW Polinema.',
                'id_unit' => 3,
                'status' => 'aktif',
            ],
            [
                'pertanyaan' => 'Kapan pendaftaran mahasiswa baru Polinema dibuka?',
                'jawaban' => 'Pendaftaran mahasiswa baru Polinema dibuka sekitar akhir bulan Desember atau awal bulan Januari hingga bulan Juni. Jadwal mengikuti pengumuman resmi masing-masing jalur penerimaan.',
                'id_unit' => 3,
                'status' => 'aktif',
            ],
            [
                'pertanyaan' => 'Apa saja jalur masuk yang tersedia bagi mahasiswa baru Polinema dan apa saja persyaratan masing-masing jalur masuk?',
                'jawaban' => 'Terdapat 3 (tiga) jalur masuk mahasiswa baru, yaitu SNBP, SNBT, dan Mandiri. Persyaratan masing-masing jalur masuk berbeda sesuai ketentuan resmi dari Dinas Pendidikan dan Polinema. Informasi SNBP dan SNBT dapat diakses pada website resmi SNPMB dan jalur Mandiri dapat diakses pada website PMB Polinema.',
                'id_unit' => 3,
                'status' => 'aktif',
            ],
            [
                'pertanyaan' => 'Bank apa saja yang melayani pembayaran pendaftaran mahasiswa baru Polinema?',
                'jawaban' => 'Pembayaran pendaftaran mahasiswa baru Polinema dapat dilakukan di bank-bank yang sudah bekerja sama dengan Polinema, antara lain BRI, BNI, BTN, dan BSI. Langkah-langkah lengkap dapat diakses di website SPMB Polinema.',
                'id_unit' => 3,
                'status' => 'aktif',
            ],
            [
                'pertanyaan' => 'Apakah calon mahasiswa baru yang belum diterima memiliki grup WhatsApp?',
                'jawaban' => 'Grup WhatsApp dibentuk setelah calon mahasiswa dipastikan sudah diterima di Polinema.',
                'id_unit' => 3,
                'status' => 'aktif',
            ],
            [
                'pertanyaan' => 'Bagaimana cara mendapatkan tautan grup WhatsApp calon mahasiswa baru Polinema?',
                'jawaban' => 'Informasi lengkap dan tautan grup WhatsApp calon mahasiswa baru Polinema dapat diperoleh melalui akun Instagram resmi BEM Polinema.',
                'id_unit' => 3,
                'status' => 'aktif',
            ],
            [
                'pertanyaan' => 'Kapan kegiatan LDK dilaksanakan?',
                'jawaban' => 'Kegiatan LDK dilaksanakan setelah calon mahasiswa baru Polinema dinyatakan diterima di Polinema. Pelaksanaannya dilakukan secara bertahap dalam beberapa gelombang.',
                'id_unit' => 3,
                'status' => 'aktif',
            ],
            [
                'pertanyaan' => 'Kapan kegiatan PKKMB Polinema dilaksanakan?',
                'jawaban' => 'Kegiatan PKKMB Polinema dilaksanakan setelah rangkaian LDK dan upacara penerimaan mahasiswa baru dilaksanakan.',
                'id_unit' => 3,
                'status' => 'aktif',
            ],
            [
                'pertanyaan' => 'Siapa yang mengkoordinasi kegiatan PKKMB Polinema?',
                'jawaban' => 'Kegiatan PKKMB Polinema dikoordinasi oleh BEM Polinema bersama pihak Kemahasiswaan Polinema.',
                'id_unit' => 3,
                'status' => 'aktif',
            ],

        ];

        DB::transaction(function () use ($faqs, $sekarang) {

            // Hapus hanya 3 FAQ lama dari seeder sebelumnya.
            $faqLama = [
                'Berapa lama proses legalisir ijazah dan transkrip di loket ULT?',
                'Apa saja syarat pengajuan penundaan atau penurunan UKT?',
                'Bagaimana prosedur pengajuan surat rekomendasi beasiswa eksternal?',
            ];

            DB::table('faq')
                ->whereIn('pertanyaan', $faqLama)
                ->delete();

            // Sinkronisasi FAQ baru tanpa membuat data duplikat.
            foreach ($faqs as $faq) {

                $identitas = [
                    'pertanyaan' => $faq['pertanyaan'],
                    'id_unit' => $faq['id_unit'],
                ];

                $sudahAda = DB::table('faq')
                    ->where($identitas)
                    ->exists();

                if ($sudahAda) {

                    DB::table('faq')
                        ->where($identitas)
                        ->update([
                            'jawaban' => $faq['jawaban'],
                            'status' => $faq['status'],
                            'diperbarui_pada' => $sekarang,
                        ]);

                } else {

                    DB::table('faq')->insert(array_merge(
                        $faq,
                        [
                            'dibuat_pada' => $sekarang,
                            'diperbarui_pada' => $sekarang,
                        ]
                    ));

                }
            }
        });
    }
}
