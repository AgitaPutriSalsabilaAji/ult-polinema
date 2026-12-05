<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BagianLayananSeeder extends Seeder
{
    public function run(): void
    {
        $sekarang = now();
    
    $data = [
    [
        'id' => 1,
        'id_layanan' => 6,
        'judul_bagian' => 'Tentang Layanan',
        'konten' => 'Cuti Akademik merupakan penundaan kegiatan perkuliahan atas permohonan mahasiswa untuk jangka waktu maksimal 2 semester berturut-turut atau 1 tahun dengan alasan tertentu. Pengajuan harus diketahui orang tua/wali dan Koordinator Program Studi serta mendapatkan persetujuan Direktur.',
        'gambar_pendukung' => null,
        'urutan_bagian' => 1,
        'dibuat_pada' => $sekarang,
    ],
    [
        'id' => 2,
        'id_layanan' => 6,
        'judul_bagian' => 'Persyaratan dan Ketentuan',
        'konten' => '1. Surat permohonan cuti akademik ditandatangani mahasiswa, diketahui orang tua dan Koordinator Program Studi.\n2. Surat diserahkan ke Urusan Persuratan dalam bentuk hardfile dan Akademik Pusat dalam bentuk softfile atau hardfile sebagai tembusan.\n3. Pengajuan cuti karena nilai akhir semester tidak lulus maksimal 2 (dua) minggu setelah Yudisium Ujian Akhir Semester.\n4. Pengajuan cuti karena putus studi akibat absensi maksimal 2 (dua) minggu setelah dinyatakan Putus Studi.\n5. Pengajuan yang melewati batas waktu tidak dapat diproses dan status mahasiswa ditetapkan sesuai ketentuan yang berlaku.\n6. Status Cuti Akademik diatur setelah surat pengajuan mendapatkan disposisi persetujuan dari Direktur.\n7. Surat balasan cuti akademik dikirimkan ke alamat mahasiswa sesuai biodata di SIAKAD dalam bentuk hardfile.\n8. Selama menjalani Cuti Akademik, mahasiswa tetap wajib melakukan daftar ulang, kecuali mahasiswa jalur masuk reguler.\n9. Mahasiswa yang telah menyelesaikan masa cuti akademik selama 2 (dua) semester dan tidak melakukan daftar ulang hingga 2 (dua) minggu awal perkuliahan dinyatakan mengundurkan diri.\n10. Surat permohonan cuti akademik yang telah disetujui Direktur tidak dapat dibatalkan dengan alasan apa pun.\n11. Cuti Akademik hanya diberikan 1 (satu) kali selama masa studi di POLINEMA dan tetap dihitung sebagai masa studi.\n12. Batas maksimal masa studi adalah 5 (lima) tahun untuk D-III dan 7 (tujuh) tahun untuk D-IV.',
        'gambar_pendukung' => null,
        'urutan_bagian' => 2,
        'dibuat_pada' => $sekarang,
    ],
    [
        'id' => 3,
        'id_layanan' => 6,
        'judul_bagian' => 'Tata Cara Pengajuan',
        'konten' => '1. Menyiapkan surat permohonan Cuti Akademik.\n2. Meminta tanda tangan mahasiswa, orang tua/wali, dan Koordinator Program Studi.\n3. Menyerahkan surat ke Akademik Pusat dan Urusan Persuratan.\n4. Menunggu disposisi dan persetujuan Direktur.\n5. Akademik Pusat memproses perubahan status mahasiswa pada SIAKAD.\n6. Surat balasan diproses untuk mendapatkan pengesahan Direktur.\n7. Surat balasan dikirimkan kepada mahasiswa yang bersangkutan.',
        'gambar_pendukung' => null,
        'urutan_bagian' => 3,
        'dibuat_pada' => $sekarang,
    ],

    [
        'id' => 4,
        'id_layanan' => 7,
        'judul_bagian' => 'Tentang Layanan',
        'konten' => 'Pengajuan Pengunduran Diri merupakan layanan administrasi bagi mahasiswa yang mengajukan permohonan untuk tidak melanjutkan studi di Politeknik Negeri Malang. Pengajuan berlaku bagi mahasiswa lama maupun mahasiswa baru dan diproses berdasarkan persetujuan Direktur.',
        'gambar_pendukung' => null,
        'urutan_bagian' => 1,
        'dibuat_pada' => $sekarang,
    ],
    [
        'id' => 5,
        'id_layanan' => 7,
        'judul_bagian' => 'Persyaratan dan Ketentuan',
        'konten' => '1. Mahasiswa mengajukan surat permohonan pengunduran diri ditandatangani mahasiswa dan orang tua serta diketahui Ketua Program Studi.\n2. Surat dikirimkan ke Akademik Pusat dalam bentuk softfile atau hardfile.\n3. Surat dikirimkan ke Urusan Persuratan dalam bentuk hardfile.\n4. Pengajuan karena nilai akhir semester tidak lulus maksimal 2 (dua) minggu setelah Yudisium Akhir Semester.\n5. Pengajuan yang melewati batas waktu tidak dapat diproses dan penetapan status mengikuti Berita Acara Yudisium.\n6. Surat pengajuan pengunduran diri yang telah diajukan tidak dapat dibatalkan.',
        'gambar_pendukung' => null,
        'urutan_bagian' => 2,
        'dibuat_pada' => $sekarang,
    ],
    [
        'id' => 6,
        'id_layanan' => 7,
        'judul_bagian' => 'Tata Cara Pengajuan',
        'konten' => '1. Mahasiswa mengajukan surat permohonan pengunduran diri yang ditandatangani mahasiswa, orang tua, dan Kajur/KPS serta ditujukan kepada Direktur.\n2. Mahasiswa menyerahkan surat ke Urusan Persuratan dan Akademik Pusat.\n3. Mahasiswa menerima disposisi dari Direktur.\n4. Admin Akademik Pusat mengatur status mahasiswa di SIAKAD dan membuat surat balasan pengunduran diri.\n5. Surat balasan diparaf oleh Kasubag Akademik dan Ka BAK, kemudian ditandatangani oleh Direktur.\n6. Admin Akademik Pusat memasukkan nomor dan tanggal surat pengunduran diri ke SIAKAD.\n7. Admin Akademik Pusat mengirimkan surat balasan pengunduran diri kepada mahasiswa yang bersangkutan beserta surat tembusan setelah disposisi Direktur diterbitkan.',
        'gambar_pendukung' => null,
        'urutan_bagian' => 3,
        'dibuat_pada' => $sekarang,
    ],

    [
        'id' => 7,
        'id_layanan' => 8,
        'judul_bagian' => 'Tentang Layanan',
        'konten' => 'Kartu Tanda Mahasiswa (KTM) merupakan kartu identitas resmi yang menunjukkan status mahasiswa aktif di Politeknik Negeri Malang. KTM juga digunakan sebagai identitas dalam berbagai keperluan akademik. Layanan KTM Hilang diberikan kepada mahasiswa yang kehilangan KTM agar dapat memperoleh kartu pengganti.',
        'gambar_pendukung' => null,
        'urutan_bagian' => 1,
        'dibuat_pada' => $sekarang,
    ],
    [
        'id' => 8,
        'id_layanan' => 8,
        'judul_bagian' => 'Persyaratan dan Ketentuan',
        'konten' => '1. Pengajuan hanya dapat dilakukan oleh mahasiswa berstatus aktif dan telah melunasi UKT.\n2. Pengajuan KTM Hilang hanya dapat dilakukan satu kali selama masa studi di Polinema.\n3. Melampirkan surat permohonan KTM Hilang yang telah ditandatangani Kepala BAK dan Admin Prodi.\n4. Melampirkan Surat Keterangan Kehilangan dari kepolisian.\n5. Mengunggah foto KTM melalui SIAKAD apabila belum tersedia.\n6. Berkas harus dinyatakan valid sebelum KTM pengganti dicetak.',
        'gambar_pendukung' => null,
        'urutan_bagian' => 2,
        'dibuat_pada' => $sekarang,
    ],
    [
        'id' => 9,
        'id_layanan' => 8,
        'judul_bagian' => 'Tata Cara Pengajuan',
        'konten' => '1. Meminta formulir surat permohonan KTM Hilang melalui layanan Akademik.\n2. Memastikan status mahasiswa aktif dan UKT telah lunas.\n3. Melengkapi formulir dengan tanda tangan Admin Prodi dan Kepala BAK.\n4. Mengurus Surat Keterangan Kehilangan di kepolisian.\n5. Menyerahkan surat permohonan dan surat kehilangan kepada layanan Akademik.\n6. Mengunggah foto KTM melalui SIAKAD apabila belum tersedia.\n7. Menunggu validasi data dan pencetakan KTM baru.\n8. Mengambil KTM pengganti di Gedung AW.',
        'gambar_pendukung' => null,
        'urutan_bagian' => 3,
        'dibuat_pada' => $sekarang,
    ],

    [
        'id' => 10,
        'id_layanan' => 9,
        'judul_bagian' => 'Tentang Layanan',
        'konten' => 'Kartu Tanda Mahasiswa (KTM) merupakan kartu identitas resmi mahasiswa Politeknik Negeri Malang. Layanan Penggantian KTM Rusak diberikan kepada mahasiswa yang mengalami kerusakan KTM agar dapat memperoleh kartu pengganti untuk menunjang keperluan akademik.',
        'gambar_pendukung' => null,
        'urutan_bagian' => 1,
        'dibuat_pada' => $sekarang,
    ],
    [
        'id' => 11,
        'id_layanan' => 9,
        'judul_bagian' => 'Persyaratan dan Ketentuan',
        'konten' => '1. Pengajuan hanya dapat dilakukan oleh mahasiswa berstatus aktif dan telah melunasi UKT.\n2. Pengajuan penggantian KTM hanya dapat dilakukan satu kali selama masa studi di Polinema.\n3. Mahasiswa wajib menunjukkan KTM yang rusak.\n4. Melengkapi surat permohonan yang ditandatangani Admin Prodi dan Kepala BAK.\n5. Mengunggah foto KTM melalui SIAKAD apabila belum tersedia.\n6. KTM lama yang rusak wajib diserahkan ketika mengambil KTM pengganti.',
        'gambar_pendukung' => null,
        'urutan_bagian' => 2,
        'dibuat_pada' => $sekarang,
    ],
    [
        'id' => 12,
        'id_layanan' => 9,
        'judul_bagian' => 'Tata Cara Pengajuan',
        'konten' => '1. Mengajukan permintaan formulir penggantian KTM kepada layanan Akademik.\n2. Menunjukkan KTM yang mengalami kerusakan.\n3. Menunggu pemeriksaan status mahasiswa dan pelunasan UKT.\n4. Melengkapi surat permohonan dengan tanda tangan Admin Prodi dan Kepala BAK.\n5. Menyerahkan surat permohonan kepada layanan Akademik.\n6. Mengunggah foto KTM melalui SIAKAD apabila belum tersedia.\n7. Menunggu validasi data dan pencetakan KTM pengganti.\n8. Menyerahkan KTM lama yang rusak dan mengambil KTM baru.',
        'gambar_pendukung' => null,
        'urutan_bagian' => 3,
        'dibuat_pada' => $sekarang,
    ],

    [
        'id' => 13,
        'id_layanan' => 10,
        'judul_bagian' => 'Tentang Layanan',
        'konten' => 'Perubahan Data Mahasiswa (PDM) merupakan layanan perbaikan data mahasiswa yang tidak sesuai dengan dokumen identitas resmi. Perubahan dilakukan berdasarkan dokumen pendukung seperti KTP, Kartu Keluarga, Akta Kelahiran, dan ijazah pendidikan sebelumnya. Pembaruan data dilakukan pada SIAKAD dan PDDIKTI.',
        'gambar_pendukung' => null,
        'urutan_bagian' => 1,
        'dibuat_pada' => $sekarang,
    ],
    [
        'id' => 14,
        'id_layanan' => 10,
        'judul_bagian' => 'Persyaratan dan Ketentuan',
        'konten' => '1. Mahasiswa harus melengkapi dokumen pendukung pada SIAKAD.\n2. Data pada dokumen harus konsisten, termasuk penulisan nama dan tanda baca.\n3. Menyiapkan KTP, KK, Akta Kelahiran, dan ijazah pendidikan sebelumnya sesuai jenis perubahan.\n4. Mengunduh dan mengisi Surat Pernyataan PDM dari SIAKAD.\n5. Surat pernyataan ditandatangani mahasiswa tanpa materai dan diunggah kembali ke SIAKAD.\n6. Proses perubahan data di PDDIKTI membutuhkan waktu maksimal 1 bulan.',
        'gambar_pendukung' => null,
        'urutan_bagian' => 2,
        'dibuat_pada' => $sekarang,
    ],
    [
        'id' => 15,
        'id_layanan' => 10,
        'judul_bagian' => 'Tata Cara Pengajuan',
        'konten' => '1. Login ke SIAKAD Polinema.\n2. Melengkapi dokumen identitas sesuai data yang akan diperbaiki.\n3. Mengunduh template Surat Pernyataan PDM.\n4. Mengisi dan menandatangani surat pernyataan tanpa materai.\n5. Mengunggah kembali surat pernyataan melalui SIAKAD.\n6. Menunggu verifikasi dan validasi oleh Admin Akademik Pusat.\n7. Admin melakukan pembaruan data SIAKAD dan mengajukan perubahan ke PDDIKTI.\n8. Menunggu proses verifikasi dan persetujuan dari operator PDDIKTI.',
        'gambar_pendukung' => null,
        'urutan_bagian' => 3,
        'dibuat_pada' => $sekarang,
    ],

    [
        'id' => 16,
        'id_layanan' => 11,
        'judul_bagian' => 'Tentang Layanan',
        'konten' => 'Surat Keterangan Kuliah (SKK) merupakan surat resmi yang menerangkan status perkuliahan mahasiswa di Politeknik Negeri Malang. Surat ini dapat digunakan sebagai dokumen pendukung pengajuan beasiswa, keperluan administrasi',
        'gambar_pendukung' => null,
        'urutan_bagian' => 1,
        'dibuat_pada' => $sekarang,
    ],
    [
        'id' => 17,
        'id_layanan' => 11,
        'judul_bagian' => 'Persyaratan dan Ketentuan',
        'konten' => '1. Pengajuan dapat dilakukan oleh mahasiswa dengan status aktif, cuti akademik, terminal, atau mengulang Tugas Akhir.\n2. Tidak memiliki tunggakan UKT/IPI.\n3. Pengajuan hanya dapat dilakukan satu kali dalam satu semester.\n4. Surat diterbitkan dalam bentuk file PDF dan dapat dicetak sendiri oleh mahasiswa.\n5. Mahasiswa berstatus lulus tidak dapat mengajukan surat SKK.',
        'gambar_pendukung' => null,
        'urutan_bagian' => 2,
        'dibuat_pada' => $sekarang,
    ],
    [
        'id' => 18,
        'id_layanan' => 11,
        'judul_bagian' => 'Tata Cara Pengajuan',
        'konten' => '1. Login ke SIAKAD Polinema.\n2. Memilih menu Surat dan Kuesioner.\n3. Memilih Permintaan Surat dan klik Tambah Data Baru.\n4. Memilih jenis Surat Keterangan Kuliah.\n5. Klik Proses Permintaan.\n6. Memeriksa notifikasi pada SIAKAD untuk mengetahui status permohonan.\n7. Mengunduh surat dalam bentuk PDF setelah dinyatakan selesai.',
        'gambar_pendukung' => null,
        'urutan_bagian' => 3,
        'dibuat_pada' => $sekarang,
    ],

    [
        'id' => 19,
        'id_layanan' => 12,
        'judul_bagian' => 'Tentang Layanan',
        'konten' => 'Surat Model C merupakan surat keterangan mahasiswa yang digunakan sebagai dokumen pendukung pengurusan tunjangan keluarga atau keperluan administrasi lainnya bagi orang tua mahasiswa yang bekerja sebagai ASN, anggota TNI, POLRI, atau pegawai BUMN.',
        'gambar_pendukung' => null,
        'urutan_bagian' => 1,
        'dibuat_pada' => $sekarang,
    ],
    [
        'id' => 20,
        'id_layanan' => 12,
        'judul_bagian' => 'Persyaratan dan Ketentuan',
        'konten' => '1. Mahasiswa masih terdaftar di Polinema dengan status aktif.\n2. Telah melakukan daftar ulang dan melunasi UKT semester berjalan.\n3. Melengkapi data orang tua melalui SIAKAD.\n4. Data mahasiswa dan orang tua harus dinyatakan valid.\n5. Mahasiswa berstatus lulus tidak dapat mengajukan surat Model C.\n6. Pengajuan hanya dapat dilakukan satu kali dalam satu semester.',
        'gambar_pendukung' => null,
        'urutan_bagian' => 2,
        'dibuat_pada' => $sekarang,
    ],
    [
        'id' => 21,
        'id_layanan' => 12,
        'judul_bagian' => 'Tata Cara Pengajuan',
        'konten' => '1. Login ke SIAKAD Polinema.\n2. Memilih menu Surat dan Kuesioner.\n3. Memilih jenis Surat Model C.\n4. Melengkapi data orang tua pada formulir yang tersedia.\n5. Mengajukan permintaan surat melalui SIAKAD.\n6. Menunggu validasi data mahasiswa dan orang tua oleh Admin Akademik Pusat.\n7. Surat diproses dan ditandatangani Kepala BAK.\n8. Mengunduh surat melalui SIAKAD setelah status permohonan selesai.',
        'gambar_pendukung' => null,
        'urutan_bagian' => 3,
        'dibuat_pada' => $sekarang,
    ],

    [
        'id' => 22,
        'id_layanan' => 13,
        'judul_bagian' => 'Tentang Layanan',
        'konten' => 'Surat Keterangan Lunas Administrasi (SKLA) merupakan surat yang menerangkan bahwa mahasiswa telah memenuhi kewajiban administrasi berupa pelunasan UKT/SPFP/IPI, validasi foto ijazah, dan validasi data ijazah. SKLA digunakan sebagai salah satu persyaratan untuk mendaftar ujian Tugas Akhir.',
        'gambar_pendukung' => null,
        'urutan_bagian' => 1,
        'dibuat_pada' => $sekarang,
    ],
    [
        'id' => 23,
        'id_layanan' => 13,
        'judul_bagian' => 'Persyaratan dan Ketentuan',
        'konten' => '1. Tidak memiliki tunggakan UKT/SPFP/IPI sampai semester berjalan.\n2. Foto ijazah telah diunggah melalui menu Tingkat Akhir pada SIAKAD dan dinyatakan valid oleh Admin Akademik Prodi.\n3. Data ijazah telah diverifikasi berdasarkan Akta Kelahiran, KK, KTP, dan ijazah pendidikan terakhir.\n4. Apabila foto atau data belum valid, mahasiswa wajib melakukan perbaikan sesuai notifikasi pada SIAKAD.',
        'gambar_pendukung' => null,
        'urutan_bagian' => 2,
        'dibuat_pada' => $sekarang,
    ],
    [
        'id' => 24,
        'id_layanan' => 13,
        'judul_bagian' => 'Tata Cara Pengajuan',
        'konten' => '1. Login ke SIAKAD Polinema.\n2. Memilih menu Surat dan Kuesioner, kemudian memilih SKLA.\n3. Memastikan seluruh komponen administrasi telah terpenuhi.\n4. Admin Akademik Pusat melakukan validasi data mahasiswa.\n5. Surat dicetak dan ditandatangani oleh Kepala BAK.\n6. Setelah status permohonan selesai, mahasiswa dapat mengunduh SKLA pada menu riwayat permintaan surat melalui SIAKAD .',
        'gambar_pendukung' => null,
        'urutan_bagian' => 3,
        'dibuat_pada' => $sekarang,
    ],

    [
        'id' => 25,
        'id_layanan' => 14,
        'judul_bagian' => 'Tentang Layanan',
        'konten' => 'Surat Keterangan Bebas Tanggungan merupakan surat yang menerangkan bahwa mahasiswa telah menyelesaikan kewajiban administrasi pada Sub Bagian Akademik dan Kemahasiswaan. Surat ini menjadi salah satu dasar penerbitan Surat Keterangan Lulus (SKL), Surat Keterangan Alumni, serta persyaratan pengambilan ijazah, transkrip, dan SKPI.',
        'gambar_pendukung' => null,
        'urutan_bagian' => 1,
        'dibuat_pada' => $sekarang,
    ],
    [
        'id' => 26,
        'id_layanan' => 14,
        'judul_bagian' => 'Persyaratan dan Ketentuan',
        'konten' => '1. Mahasiswa telah dinyatakan lulus melalui yudisium dan statusnya telah diperbarui pada SIAKAD.\n2. Telah melunasi UKT/SPFP/IPI.\n3. Foto dan data ijazah telah dinyatakan valid pada SIAKAD.\n4. SKKM telah memenuhi minimal 13 poin wajib untuk D-III dan 15 poin wajib untuk D-IV serta divalidasi hingga tingkat DPK.\n5. Telah mengisi data alumni melalui alumni.polinema.ac.id dan dinyatakan valid.\n6. Surat digunakan untuk memenuhi persyaratan administrasi kelulusan dan pendaftaran wisuda sesuai ketentuan yang berlaku.',
        'gambar_pendukung' => null,
        'urutan_bagian' => 2,
        'dibuat_pada' => $sekarang,
    ],
    [
        'id' => 27,
        'id_layanan' => 14,
        'judul_bagian' => 'Tata Cara Pengajuan',
        'konten' => '1. Memastikan seluruh persyaratan bebas tanggungan telah terpenuhi.\n2. Request bebas tanggungan melalui siakad di menu permintaan surat di sub menu bebas tanggungan.\n3. Admin Akademik Pusat dan Kemahasiswaan melakukan validasi data.\n4. Cek status permintaan surat apabila statusnya telah selesai maka surat dapat di download melalui riwayat permintaan surat',
        'gambar_pendukung' => null,
        'urutan_bagian' => 3,
        'dibuat_pada' => $sekarang,
    ],

    [
        'id' => 28,
        'id_layanan' => 15,
        'judul_bagian' => 'Tentang Layanan',
        'konten' => 'Surat Keterangan Pernah Kuliah (SKPK) merupakan surat resmi yang menerangkan bahwa seseorang pernah menempuh pendidikan di Politeknik Negeri Malang, tetapi tidak menyelesaikan studi karena mengundurkan diri, putus studi, atau keluar. Surat ini dapat digunakan sebagai dokumen pendukung untuk melanjutkan pendidikan ke perguruan tinggi lain dengan melampirkan Kartu Hasil Studi (KHS).',
        'gambar_pendukung' => null,
        'urutan_bagian' => 1,
        'dibuat_pada' => $sekarang,
    ],
    [
        'id' => 29,
        'id_layanan' => 15,
        'judul_bagian' => 'Persyaratan dan Ketentuan',
        'konten' => '1. Pengajuan hanya dapat dilakukan oleh mahasiswa berstatus Mengundurkan Diri, Putus Studi, atau Keluar.\n2. Mengajukan surat permohonan yang ditujukan kepada Direktur Polinema.\n3. Melampirkan Kartu Hasil Studi (KHS) selama menempuh pendidikan di Polinema.\n4. Surat ditandatangani oleh Wakil Direktur I.\n5. Pengakuan semester yang pernah ditempuh disesuaikan dengan lama masa studi mahasiswa di Polinema.',
        'gambar_pendukung' => null,
        'urutan_bagian' => 2,
        'dibuat_pada' => $sekarang,
    ],
    [
        'id' => 30,
        'id_layanan' => 15,
        'judul_bagian' => 'Tata Cara Pengajuan',
        'konten' => '1. Membuat surat permohonan penerbitan SKPK yang ditujukan kepada Direktur Polinema.\n2. Melengkapi biodata dan melampirkan KHS selama menempuh perkuliahan.\n3. Menyerahkan permohonan secara online atau offline kepada layanan Akademik.\n4. Menunggu proses verifikasi data oleh Akademik Pusat.\n5. Surat diproses dan ditandatangani oleh Wakil Direktur I.\n6. Menerima atau mengambil surat setelah proses penerbitan selesai.',
        'gambar_pendukung' => null,
        'urutan_bagian' => 3,
        'dibuat_pada' => $sekarang,
    ],

    [
        'id' => 31,
        'id_layanan' => 16,
        'judul_bagian' => 'Tentang Layanan',
        'konten' => 'Layanan Pembaruan Status karena Kematian merupakan layanan administrasi untuk memperbarui status mahasiswa yang meninggal dunia pada SIAKAD. Surat Keterangan Kematian diterbitkan oleh Kepala BAK sebagai arsip dan dasar pelaporan data keluar mahasiswa pada PDDIKTI.',
        'gambar_pendukung' => null,
        'urutan_bagian' => 1,
        'dibuat_pada' => $sekarang,
    ],
    [
        'id' => 32,
        'id_layanan' => 16,
        'judul_bagian' => 'Persyaratan dan Ketentuan',
        'konten' => '1. Pengajuan dilakukan oleh wali mahasiswa.\n2. Melampirkan Akta Kematian atau Surat Keterangan Kematian.\n3. Dokumen diserahkan kepada Admin Akademik Program Studi dan Admin Akademik Pusat.\n4. Perubahan status menjadi Meninggal Dunia dilakukan berdasarkan dokumen yang telah diverifikasi.',
        'gambar_pendukung' => null,
        'urutan_bagian' => 2,
        'dibuat_pada' => $sekarang,
    ],
    [
        'id' => 33,
        'id_layanan' => 16,
        'judul_bagian' => 'Tata Cara Pengajuan',
        'konten' => '1. Wali mahasiswa mempersiapkan Akta Kematian atau Surat Keterangan Kematian.\n2. Menyerahkan dokumen kepada Admin Akademik Program Studi dan Admin Akademik Pusat.\n3. Admin Akademik Pusat memverifikasi dokumen.\n4. Status mahasiswa diperbarui menjadi Meninggal Dunia pada SIAKAD.\n5. Surat Keterangan Kematian diproses dan disahkan oleh pihak berwenang.\n6. Nomor dan tanggal surat dicatat pada SIAKAD.',
        'gambar_pendukung' => null,
        'urutan_bagian' => 3,
        'dibuat_pada' => $sekarang,
    ],

    [
        'id' => 34,
        'id_layanan' => 17,
        'judul_bagian' => 'Tentang Layanan',
        'konten' => 'Surat Keterangan Alumni merupakan surat resmi yang menerangkan bahwa seseorang benar-benar pernah menempuh pendidikan di Politeknik Negeri Malang hingga dinyatakan lulus. Surat ini digunakan untuk berbagai keperluan administrasi, seperti melanjutkan pendidikan, kenaikan pangkat, atau keperluan jabatan.',
        'gambar_pendukung' => null,
        'urutan_bagian' => 1,
        'dibuat_pada' => $sekarang,
    ],
    [
        'id' => 35,
        'id_layanan' => 17,
        'judul_bagian' => 'Persyaratan dan Ketentuan',
        'konten' => '1. Mengajukan surat permohonan penerbitan Surat Keterangan Alumni yang ditujukan kepada Direktur.\n2. Melampirkan fotokopi ijazah.\n3. Melampirkan fotokopi transkrip nilai.\n4. Melampirkan fotokopi KTP.\n5. Data nama, NIM, program studi, IPK, nomor ijazah, dan nomor transkrip harus sesuai dengan database Akademik Polinema.\n6. Surat diproses apabila seluruh data dan dokumen dinyatakan valid.\n7. Surat disahkan oleh Kepala BAK.',
        'gambar_pendukung' => null,
        'urutan_bagian' => 2,
        'dibuat_pada' => $sekarang,
    ],
    [
        'id' => 36,
        'id_layanan' => 17,
        'judul_bagian' => 'Tata Cara Pengajuan',
        'konten' => '1. Membuat surat permohonan yang ditujukan kepada Direktur Polinema dengan melampirkan nomer WA yang dapat dihubungi.\n2. Menyiapkan fotokopi ijazah, transkrip nilai, dan KTP.\n3. Menyerahkan permohonan melalui Urusan Persuratan di Gedung AA lantai 1 atau melalui email akademikpusat@polinema.ac.id.\n4. Menunggu disposisi dan verifikasi data oleh Akademik Pusat.\n5. Surat diproses dan disahkan oleh Kepala BAK.\n6. Surat akan dikirim melalui nomer WA alumni yang telah dilampirkan.',
        'gambar_pendukung' => null,
        'urutan_bagian' => 3,
        'dibuat_pada' => $sekarang,
    ],

    [
        'id' => 37,
        'id_layanan' => 18,
        'judul_bagian' => 'Tentang Layanan',
        'konten' => 'Surat Keterangan Ijazah/Transkrip Hilang merupakan surat resmi yang diterbitkan bagi alumni yang kehilangan ijazah atau transkrip. Surat ini menjadi dokumen keterangan pengganti karena ijazah dan transkrip asli hanya diterbitkan satu kali dan tidak dapat dicetak kembali apabila hilang atau rusak.',
        'gambar_pendukung' => null,
        'urutan_bagian' => 1,
        'dibuat_pada' => $sekarang,
    ],
    [
        'id' => 38,
        'id_layanan' => 18,
        'judul_bagian' => 'Persyaratan dan Ketentuan',
        'konten' => '1. Mengajukan surat permohonan kepada Direktur Polinema.\n2. Melampirkan Surat Keterangan Kehilangan dari kepolisian.\n3. Melampirkan fotokopi ijazah.\n4. Melampirkan fotokopi transkrip nilai.\n5. Melampirkan fotokopi KTP.\n6. Data alumni harus sesuai dengan database Akademik Polinema.\n7. Surat diproses apabila seluruh dokumen dan data dinyatakan valid.\n8. Surat diparaf Wakil Direktur I dan ditandatangani Direktur.\n9. Waktu penyelesaian sekitar 3–5 hari kerja.',
        'gambar_pendukung' => null,
        'urutan_bagian' => 2,
        'dibuat_pada' => $sekarang,
    ],
    [
        'id' => 39,
        'id_layanan' => 18,
        'judul_bagian' => 'Tata Cara Pengajuan',
        'konten' => '1. Membuat surat permohonan penerbitan Surat Keterangan Ijazah/Transkrip Hilang.\n2. Menyiapkan surat kehilangan dari kepolisian, fotokopi ijazah, transkrip, dan KTP.\n3. Menyerahkan permohonan melalui Urusan Persuratan Gedung AA lantai 1 atau email akademikpusat@polinema.ac.id.\n4. Menunggu disposisi Direktur dan verifikasi data oleh Akademik Pusat.\n5. Surat diproses untuk mendapatkan pengesahan Direktur.\n6. Menerima Surat Keterangan Ijazah/Transkrip Hilang setelah selesai.',
        'gambar_pendukung' => null,
        'urutan_bagian' => 3,
        'dibuat_pada' => $sekarang,
    ],

    [
        'id' => 40,
        'id_layanan' => 19,
        'judul_bagian' => 'Tentang Layanan',
        'konten' => 'Surat Keterangan Ijazah/Transkrip Salah Penulisan merupakan surat resmi yang diterbitkan apabila terdapat kesalahan penulisan data pada ijazah atau transkrip alumni. Penerbitan surat dilakukan berdasarkan verifikasi dokumen identitas dan dokumen pendidikan yang menjadi dasar pembuktian data yang benar.',
        'gambar_pendukung' => null,
        'urutan_bagian' => 1,
        'dibuat_pada' => $sekarang,
    ],
    [
        'id' => 41,
        'id_layanan' => 19,
        'judul_bagian' => 'Persyaratan dan Ketentuan',
        'konten' => '1. Alumni telah menyelesaikan Bebas Tanggungan dan telah menerima ijazah, transkrip, serta SKPI.\n2. Mengajukan surat permohonan kepada Direktur.\n3. Melampirkan fotokopi ijazah dan transkrip yang terdapat kesalahan penulisan.\n4. Melampirkan Akta Kelahiran.\n5. Melampirkan ijazah SMA/SMK/MA.\n6. Melampirkan KTP.\n7. Pengajuan hanya diproses satu kali oleh Admin Akademik Pusat.\n8. Pengambilan surat fisik maksimal satu bulan sejak tanggal penerbitan.\n9. Pengambilan oleh orang lain wajib menggunakan surat kuasa bermaterai dan KTP kedua belah pihak.',
        'gambar_pendukung' => null,
        'urutan_bagian' => 2,
        'dibuat_pada' => $sekarang,
    ],
    [
        'id' => 42,
        'id_layanan' => 19,
        'judul_bagian' => 'Tata Cara Pengajuan',
        'konten' => '1. Menyiapkan surat permohonan yang ditujukan kepada Direktur.\n2. Melengkapi seluruh dokumen pendukung sesuai data yang akan diperbaiki.\n3. Menyerahkan permohonan ke Bagian Akademik dan Urusan Persuratan.\n4. Menunggu verifikasi kelengkapan dan kesesuaian dokumen oleh Akademik Pusat.\n5. Surat diproses untuk mendapatkan paraf Kasubag Akademik dan Kepala BAK serta tanda tangan Direktur.\n6. Surat diberi nomor dan tanggal penerbitan.\n7. Mengambil surat keterangan setelah proses selesai.',
        'gambar_pendukung' => null,
        'urutan_bagian' => 3,
        'dibuat_pada' => $sekarang,
    ],

    [
        'id' => 43,
        'id_layanan' => 20,
        'judul_bagian' => 'Tentang Layanan',
        'konten' => 'Legalisir Ijazah merupakan proses pengesahan salinan ijazah melalui pembubuhan stempel basah dan tanda tangan Wakil Direktur I sebagai bukti bahwa salinan dokumen sesuai dengan dokumen aslinya. Dokumen yang telah dilegalisir dapat digunakan untuk keperluan administrasi, seperti melamar pekerjaan dan melanjutkan pendidikan.',
        'gambar_pendukung' => null,
        'urutan_bagian' => 1,
        'dibuat_pada' => $sekarang,
    ],
    [
        'id' => 44,
        'id_layanan' => 20,
        'judul_bagian' => 'Persyaratan dan Ketentuan',
        'konten' => '1. Alumni wajib mengisi Tracer Study melalui alumni.polinema.ac.id sebelum mengajukan legalisir.\n2. Melampirkan fotokopi ijazah yang tidak terpotong dan sesuai dengan dokumen asli.\n3. Menunjukkan ijazah asli untuk proses pemeriksaan.\n4. Jumlah legalisir maksimal 5 lembar.\n5. Proses legalisir paling lama 5 hari kerja sejak permintaan.\n6. Dokumen legalisir harus diambil maksimal 1 tahun sejak permintaan. Setelah melewati batas tersebut, dokumen akan dimusnahkan.\n7. Legalisir online hanya tersedia bagi alumni yang lulus sebelum 14 Februari 2022.',
        'gambar_pendukung' => null,
        'urutan_bagian' => 2,
        'dibuat_pada' => $sekarang,
    ],
    [
        'id' => 45,
        'id_layanan' => 20,
        'judul_bagian' => 'Tata Cara Pengajuan',
        'konten' => 'Legalisir Offline:\n1. Mengisi Tracer Study melalui alumni.polinema.ac.id.\n2. Menyerahkan maksimal 5 lembar fotokopi ijazah dan menunjukkan ijazah asli.\n3. Menunjukkan bukti pengisian Tracer Study.\n4. Menunggu proses verifikasi dan tanda tangan Wakil Direktur I.\n5. Dokumen dibubuhi stempel basah dan dapat diambil dengan bukti pengambilan.\n\nLegalisir Online:\n1. Login ke SIMFONI menggunakan user login yang sama dengan SIAKAD.\n2. Pilih menu Sistem, sub menu Ijazah Digital, mengisi / konfirmasi alamat email aktif untuk pengiriman ijazah.\n3. Pastikan alamat email sudah benar valid kemudian klik Kirim Ijazah.\n4. Ijazah Digital akan dikirimkan ke alamat email berupa link download Ijazah Digital yang dapat diakses dalam waktu 1x24 jam setelah menerima email.\n5. Jika pada saat klik diarahkan untuk login SIMFONI,silahkan login terlebih dahulu kemudian klik ulang link ijazah.\n6. Informasi terkait pendunduhan ijazah digital lebih lengkap dapat dilihat pada halaman pengumuman',
        'gambar_pendukung' => null,
        'urutan_bagian' => 3,
        'dibuat_pada' => $sekarang,
    ],

    [
        'id' => 46,
        'id_layanan' => 21,
        'judul_bagian' => 'Tentang Layanan',
        'konten' => 'Ijazah Digital merupakan dokumen kelulusan resmi dalam bentuk PDF yang dilengkapi tanda tangan elektronik tersertifikasi dan stempel digital TERA PERURI. Layanan Pengiriman Ijazah Digital digunakan untuk mengirimkan dokumen ijazah digital kepada alumni melalui alamat email yang telah didaftarkan.',
        'gambar_pendukung' => null,
        'urutan_bagian' => 1,
        'dibuat_pada' => $sekarang,
    ],
    [
        'id' => 47,
        'id_layanan' => 21,
        'judul_bagian' => 'Persyaratan dan Ketentuan',
        'konten' => '1. Ijazah Digital tersedia bagi lulusan setelah 14 Februari 2022 atau mulai periode Semester Genap 2021/2022.\n2. Alumni telah menyelesaikan Bebas Tanggungan.\n3. Alumni telah mengambil ijazah fisik, transkrip, dan SKPI.\n4. Memiliki alamat email aktif yang telah didaftarkan melalui alumni.polinema.ac.id.\n5. Email tujuan tidak boleh menggunakan domain @polinema.ac.id.\n6. Dokumen ijazah digital berformat PDF dan dilengkapi tanda tangan elektronik serta QR Code.\n7. Keaslian dokumen dapat diverifikasi melalui tte.kominfo.go.id/verifyPDF atau aplikasi PERURI Scanner.\n8. Dokumen tidak boleh diubah atau disunting karena dapat menyebabkan ijazah digital tidak valid.\n9. Waktu penyelesaian sekitar 1–2 hari kerja.',
        'gambar_pendukung' => null,
        'urutan_bagian' => 2,
        'dibuat_pada' => $sekarang,
    ],
    [
        'id' => 48,
        'id_layanan' => 21,
        'judul_bagian' => 'Tata Cara Pengajuan',
        'konten' => '1. Menyelesaikan Bebas Tanggungan dan mengambil ijazah fisik, transkrip, serta SKPI.\n2. Login ke alumni.polinema.ac.id.\n3. Memilih menu Sistem, kemudian Ijazah Digital.\n4. Memeriksa notifikasi riwayat penyelesaian administrasi.\n5. Mendaftarkan alamat email tujuan pengiriman ijazah digital.\n6. Melakukan konfirmasi akhir pengiriman.\n7. Mengunduh dan menyimpan file ijazah digital yang diterima melalui email.\n8. Melakukan konfirmasi penerimaan ijazah digital.',
        'gambar_pendukung' => null,
        'urutan_bagian' => 3,
        'dibuat_pada' => $sekarang,
    ],

    [
        'id' => 49,
        'id_layanan' => 22,
        'judul_bagian' => 'Tentang Layanan',
        'konten' => 'Pendaftaran Wisuda merupakan layanan administrasi bagi mahasiswa yang telah menyelesaikan studi dan dinyatakan lulus di Politeknik Negeri Malang. Melalui layanan ini, calon wisudawan dapat mendaftarkan diri untuk mengikuti pelaksanaan wisuda sesuai jadwal, kuota, dan gelombang yang telah ditentukan oleh Polinema.',
        'gambar_pendukung' => null,
        'urutan_bagian' => 1,
        'dibuat_pada' => $sekarang,
    ],
    [
        'id' => 50,
        'id_layanan' => 22,
        'judul_bagian' => 'Persyaratan dan Ketentuan',
        'konten' => '1. Pendaftar telah dinyatakan lulus dan memiliki status kelulusan pada sistem akademik.\n2. Pendaftaran dilakukan secara online melalui alumni.polinema.ac.id.\n3. Pendaftaran hanya dapat dilakukan ketika jadwal pendaftaran dan pelaksanaan wisuda telah diumumkan.\n4. Data pendaftaran, terutama alamat email, harus diisi dengan benar.\n5. Pendaftar akan disetujui mengikuti wisuda oleh panitia dengan mempertimbangkan tanggal dan kuota tersedia.\n6. Apabila kuota gelombang pertama telah terpenuhi, pendaftar dapat dialihkan ke gelombang berikutnya selama memenuhi kuota.',
        'gambar_pendukung' => null,
        'urutan_bagian' => 2,
        'dibuat_pada' => $sekarang,
    ],
    [
        'id' => 51,
        'id_layanan' => 22,
        'judul_bagian' => 'Tata Cara Pendaftaran',
        'konten' => '1. Mengakses alumni.polinema.ac.id.\n2. Login dan memilih menu Jadwal Wisuda Saya.\n3. Mengisi data pendaftaran, termasuk alamat email yang aktif.\n4. Menunggu proses verifikasi dan validasi oleh panitia wisuda.\n5. Memeriksa jadwal wisuda, jadwal pengambilan toga, dan nomor kursi setelah pendaftaran disetujui.\n6. Mengambil toga sesuai jadwal yang ditentukan.\n7. Mengunduh undangan digital dan QR Code melalui website Alumni Polinema.\n8. Mengikuti gladi bersih dan pelaksanaan wisuda sesuai jadwal.',
        'gambar_pendukung' => null,
        'urutan_bagian' => 3,
        'dibuat_pada' => $sekarang,
    ],               
                [
                    'id' => 52,
                    'id_layanan' => 1,
                    'judul_bagian' => 'Tentang Layanan',
                    'konten' => 'Kunjungan sekolah merupakan layanan penerimaan kunjungan dari sekolah atau instansi pendidikan ke Politeknik Negeri Malang. Kegiatan dapat berupa pengenalan lingkungan kampus, kampus tour, maupun kunjungan industri ke laboratorium jurusan tertentu.',
                    'gambar_pendukung' => null,
                    'urutan_bagian' => 1,
                    'dibuat_pada' => $sekarang,
                ],
                [
                    'id' => 53,
                    'id_layanan' => 1,
                    'judul_bagian' => 'Persyaratan Pengajuan',
                    'konten' => 'Sekolah perlu menyiapkan surat permohonan kunjungan yang ditujukan kepada Direktur Politeknik Negeri Malang. Surat permohonan harus mencantumkan:
            1. Hari dan tanggal pelaksanaan.
            2. Waktu pelaksanaan.
            3. Jumlah peserta kunjungan.
            4. Tujuan dan maksud kunjungan.
            5. Jenis kegiatan yang ingin dilaksanakan.

            Apabila sekolah menginginkan kunjungan industri atau kunjungan ke laboratorium jurusan tertentu, surat permohonan juga harus ditujukan kepada Ketua Jurusan yang dituju dengan menjelaskan kebutuhan kunjungan secara terperinci.',
                    'gambar_pendukung' => null,
                    'urutan_bagian' => 2,
                    'dibuat_pada' => $sekarang,
                ],
                [
                    'id' => 54,
                    'id_layanan' => 1,
                    'judul_bagian' => 'Prosedur Pengajuan',
                    'konten' => '1. Sekolah menyusun surat permohonan kunjungan.
            2. Mencantumkan jadwal, jumlah peserta, dan kegiatan yang diinginkan dalam surat permohonan.
            3. Mengirimkan surat permohonan yang ditujukan kepada Direktur Politeknik Negeri Malang.
            4. Apabila kunjungan melibatkan jurusan tertentu, surat juga ditujukan kepada Ketua Jurusan terkait.
            5. Mengirimkan surat melalui WhatsApp, email, atau secara langsung ke bagian umum Polinema.
            6. Menunggu konfirmasi dan koordinasi jadwal dari pihak Polinema.',
                    'gambar_pendukung' => null,
                    'urutan_bagian' => 3,
                    'dibuat_pada' => $sekarang,
                ],
                [
                    'id' => 67,
                    'id_layanan' => 1,
                    'judul_bagian' => 'Ketentuan Kunjungan',
                    'konten' => '1. Kunjungan sekolah tidak dikenakan biaya atau gratis.
            2. Sekolah dapat mengajukan tanggal kunjungan sesuai kebutuhan.
            3. Selama renovasi gedung, kapasitas ruangan kecil maksimal 120 orang.
            4. Kapasitas ruangan sedang maksimal 280 orang.
            5. Ketersediaan ruangan dan jadwal mengikuti konfirmasi dari pihak Polinema.',
                    'gambar_pendukung' => null,
                    'urutan_bagian' => 4,
                    'dibuat_pada' => $sekarang,
                ],
                [
                    'id' => 68,
                    'id_layanan' => 1,
                    'judul_bagian' => 'Ketentuan Kampus Tour dan Kunjungan Industri',
                    'konten' => 'Sekolah yang ingin melaksanakan kampus tour atau kunjungan industri wajib mencantumkan kegiatan tersebut dalam surat permohonan. Pengajuan disarankan dilakukan paling lambat 30 hari sebelum pelaksanaan kegiatan agar pihak Humas dan jurusan terkait memiliki waktu untuk melakukan koordinasi.',
                    'gambar_pendukung' => null,
                    'urutan_bagian' => 5,
                    'dibuat_pada' => $sekarang,
                ],
                [
                    'id' => 55,
                    'id_layanan' => 2,
                    'judul_bagian' => 'Tentang Layanan',
                    'konten' => 'EDUFAIR merupakan kegiatan pameran pendidikan yang melibatkan Politeknik Negeri Malang sebagai peserta atau pihak yang berpartisipasi dalam kegiatan tersebut. Pengajuan partisipasi dilakukan melalui penyerahan proposal kepada Unit Humas dan Kerja Sama untuk ditinjau dan diteruskan kepada pimpinan.',
                    'gambar_pendukung' => null,
                    'urutan_bagian' => 1,
                    'dibuat_pada' => $sekarang,
                ],
                [
                    'id' => 56,
                    'id_layanan' => 2,
                    'judul_bagian' => 'Persyaratan Pengajuan',
                    'konten' => 'Pihak penyelenggara perlu menyiapkan proposal EDUFAIR yang memuat informasi:
            1. Nama acara.
            2. Tanggal pelaksanaan.
            3. Lokasi kegiatan.
            4. Ketentuan partisipasi.',
                    'gambar_pendukung' => null,
                    'urutan_bagian' => 2,
                    'dibuat_pada' => $sekarang,
                ],
                [
                    'id' => 57,
                    'id_layanan' => 2,
                    'judul_bagian' => 'Prosedur Pengajuan dan Disposisi',
                    'konten' => '1. Penyelenggara menyerahkan proposal EDUFAIR kepada Unit Humas dan Kerja Sama Polinema.
            2. Petugas Humas menerima proposal yang diajukan.
            3. Petugas Humas meneruskan proposal kepada pimpinan untuk mendapatkan disposisi.
            4. Pimpinan menerima dan meninjau proposal EDUFAIR.
            5. Pimpinan memberikan disposisi berupa persetujuan (ACC) terhadap proposal.',
                    'gambar_pendukung' => null,
                    'urutan_bagian' => 3,
                    'dibuat_pada' => $sekarang,
                ],
                [
                    'id' => 58,
                    'id_layanan' => 3,
                    'judul_bagian' => 'Tentang Layanan',
                    'konten' => 'Layanan liputan kegiatan merupakan fasilitas pengajuan dokumentasi dan peliputan kegiatan di lingkungan Politeknik Negeri Malang. Layanan ini ditangani oleh Unit Humas dan Kerja Sama untuk mendukung dokumentasi berbagai kegiatan kampus.',
                    'gambar_pendukung' => null,
                    'urutan_bagian' => 1,
                    'dibuat_pada' => $sekarang,
                ],
                [
                    'id' => 59,
                    'id_layanan' => 3,
                    'judul_bagian' => 'Persyaratan Pengajuan',
                    'konten' => 'Pemohon perlu menyiapkan informasi kegiatan yang meliputi:
            1. Nama kegiatan.
            2. Tanggal dan jam pelaksanaan.
            3. Lokasi kegiatan.
            4. Jenis dokumentasi yang diminta.',
                    'gambar_pendukung' => null,
                    'urutan_bagian' => 2,
                    'dibuat_pada' => $sekarang,
                ],
                [
                    'id' => 60,
                    'id_layanan' => 3,
                    'judul_bagian' => 'Prosedur Pengajuan',
                    'konten' => '1. Pemohon mengisi formulir pengajuan liputan kegiatan.
            2. Mencantumkan nama kegiatan, tanggal dan jam pelaksanaan, serta lokasi kegiatan.
            3. Memilih atau menjelaskan jenis dokumentasi yang dibutuhkan.
            4. Mengirimkan formulir pengajuan kepada Unit Humas dan Kerja Sama.
            5. Menunggu konfirmasi dari petugas Humas terkait pengajuan liputan.',
                    'gambar_pendukung' => null,
                    'urutan_bagian' => 3,
                    'dibuat_pada' => $sekarang,
                ],
                [
                    'id' => 61,
                    'id_layanan' => 4,
                    'judul_bagian' => 'Tentang SPMB',
                    'konten' => 'Seleksi Penerimaan Mahasiswa Baru (SPMB) merupakan proses penerimaan calon mahasiswa baru di Politeknik Negeri Malang melalui beberapa jalur seleksi. Pendaftaran biasanya dimulai pada akhir Desember atau awal Januari dan berlangsung hingga sekitar Juni. Jadwal pendaftaran setiap jalur mengikuti pengumuman resmi dari Polinema maupun penyelenggara seleksi nasional.',
                    'gambar_pendukung' => null,
                    'urutan_bagian' => 1,
                    'dibuat_pada' => $sekarang,
                ],
                [
                    'id' => 62,
                    'id_layanan' => 4,
                    'judul_bagian' => 'Jalur Penerimaan Mahasiswa Baru',
                    'konten' => 'Politeknik Negeri Malang memiliki tiga jalur penerimaan mahasiswa baru:
            1. SNBP (Seleksi Nasional Berdasarkan Prestasi), yaitu jalur seleksi nasional berdasarkan prestasi akademik sesuai ketentuan penyelenggara SNPMB.
            2. SNBT (Seleksi Nasional Berdasarkan Tes), yaitu jalur seleksi nasional berdasarkan hasil tes sesuai ketentuan penyelenggara SNPMB.
            3. Jalur Mandiri, yaitu jalur penerimaan yang diselenggarakan oleh Politeknik Negeri Malang dengan mekanisme pendaftaran dan persyaratan sesuai ketentuan kampus.',
                    'gambar_pendukung' => null,
                    'urutan_bagian' => 2,
                    'dibuat_pada' => $sekarang,
                ],
                [
                    'id' => 63,
                    'id_layanan' => 4,
                    'judul_bagian' => 'Persyaratan Pendaftaran',
                    'konten' => 'Persyaratan pendaftaran berbeda-beda berdasarkan jalur seleksi yang dipilih.

            1. SNBP dan SNBT: Calon mahasiswa wajib memenuhi persyaratan sesuai ketentuan resmi masing-masing jalur yang dapat diperiksa melalui website SNPMB.
            2. Jalur Mandiri: Berdasarkan hasil wawancara, persyaratan mencakup ketentuan tahun kelulusan, umumnya lulusan tiga tahun terakhir, serta persyaratan bebas narkoba.

            Calon mahasiswa perlu memeriksa pengumuman resmi untuk mengetahui persyaratan lengkap dan ketentuan tahun kelulusan pada periode pendaftaran yang diikuti.',
                    'gambar_pendukung' => null,
                    'urutan_bagian' => 3,
                    'dibuat_pada' => $sekarang,
                ],
                [
                    'id' => 69,
                    'id_layanan' => 4,
                    'judul_bagian' => 'Prosedur Pendaftaran SNBP dan SNBT',
                    'konten' => 'Pendaftaran SNBP dan SNBT mengikuti mekanisme seleksi nasional. Calon mahasiswa dapat melakukan tahapan pendaftaran dengan mengikuti petunjuk resmi yang tersedia pada website SNPMB, mulai dari registrasi, pengisian data, pemilihan program studi, hingga tahapan seleksi sesuai jalur yang dipilih.',
                    'gambar_pendukung' => null,
                    'urutan_bagian' => 4,
                    'dibuat_pada' => $sekarang,
                ],
                [
                    'id' => 70,
                    'id_layanan' => 4,
                    'judul_bagian' => 'Prosedur Pendaftaran Jalur Mandiri',
                    'konten' => '1. Calon mahasiswa mengakses website pendaftaran PMB Polinema.
            2. Melakukan pendaftaran dan mengisi formulir pendaftaran calon mahasiswa baru.
            3. Melakukan pembayaran biaya pendaftaran melalui bank yang bekerja sama dengan Polinema.
            4. Setelah pembayaran berhasil, calon mahasiswa memperoleh username dan password.
            5. Login kembali ke sistem menggunakan username dan password tersebut.
            6. Melengkapi atau memperbarui data pendaftaran, termasuk data orang tua dan pilihan program studi.
            7. Memastikan seluruh data yang dimasukkan sudah benar.
            8. Menunggu proses verifikasi pembaruan data sekitar 2–3 hari.
            9. Mencetak kartu ujian sesuai jadwal yang ditentukan.',
                    'gambar_pendukung' => null,
                    'urutan_bagian' => 5,
                    'dibuat_pada' => $sekarang,
                ],           

                [
                    'id' => 64,
                    'id_layanan' => 5,
                    'judul_bagian' => 'Tentang Layanan',
                    'konten' => 'Layanan Informasi dan Pengaduan PPID merupakan layanan yang menyediakan akses bagi masyarakat untuk memperoleh informasi publik serta menyampaikan pengaduan terkait penyelenggaraan layanan dan kegiatan di Politeknik Negeri Malang. Layanan ini dikelola melalui Pejabat Pengelola Informasi dan Dokumentasi (PPID) Polinema.',
                    'gambar_pendukung' => null,
                    'urutan_bagian' => 1,
                    'dibuat_pada' => $sekarang,
                ],
                [
                    'id' => 65,
                    'id_layanan' => 5,
                    'judul_bagian' => 'Jenis Layanan',
                    'konten' => 'PPID Polinema menyediakan beberapa jenis layanan, antara lain:
1. Permohonan Informasi Publik, yaitu layanan untuk memperoleh informasi publik yang dikuasai Polinema.
2. Pengajuan Keberatan Informasi, yaitu layanan untuk mengajukan keberatan apabila permohonan informasi tidak dipenuhi sesuai ketentuan.
3. Pengaduan, yaitu layanan untuk menyampaikan keluhan atau laporan terkait penyelenggaraan layanan di Polinema.',
                    'gambar_pendukung' => null,
                    'urutan_bagian' => 2,
                    'dibuat_pada' => $sekarang,
                ],
                [
                    'id' => 66,
                    'id_layanan' => 5,
                    'judul_bagian' => 'Prosedur Pelayanan',
                    'konten' => '1. Pengguna memilih layanan Informasi dan Pengaduan PPID pada ULT Polinema.
2. Pengguna membaca informasi mengenai layanan PPID.
3. Sistem mengarahkan pengguna ke website resmi PPID Polinema.
4. Pengguna memilih jenis layanan yang dibutuhkan.
5. Pengguna mengikuti petunjuk dan mengisi formulir yang tersedia pada website PPID.
6. Pengguna memantau tindak lanjut permohonan informasi atau pengaduan melalui kanal resmi PPID.

Akses website PPID Polinema melalui ppid.polinema.ac.id.',
                    'gambar_pendukung' => null,
                    'urutan_bagian' => 3,
                    'dibuat_pada' => $sekarang,
                ],
                [
                    'id' => 71,
                    'id_layanan' => 23,
                    'judul_bagian' => 'Tentang Layanan',
                    'konten' => 'Tracer Study merupakan layanan penelusuran alumni Polinema untuk memperoleh informasi mengenai perkembangan dan aktivitas alumni setelah menyelesaikan pendidikan. Pengelolaan data Tracer Study dilakukan oleh operator melalui sistem Alumni Polinema.',
                    'gambar_pendukung' => null,
                    'urutan_bagian' => 1,
                    'dibuat_pada' => $sekarang,
                ],
                [
                    'id' => 72,
                    'id_layanan' => 23,
                    'judul_bagian' => 'Akses Tracer Study',
                    'konten' => '1. Pengguna harus login dan memiliki hak akses untuk menggunakan fitur Tracer Study.
2. Pengguna yang belum login tetap dapat mengakses website Alumni untuk melihat informasi umum yang tersedia.',
                    'gambar_pendukung' => null,
                    'urutan_bagian' => 2,
                    'dibuat_pada' => $sekarang,
                ],
                [
                    'id' => 73,
                    'id_layanan' => 23,
                    'judul_bagian' => 'Informasi pada Website Alumni',
                    'konten' => 'Website Alumni Polinema menyediakan beberapa informasi dan layanan, antara lain:
1. Data alumni.
2. Pengumuman terkait ijazah alumni.
3. Layanan legalisasi ijazah secara online.
4. Informasi bagi wisudawan.

Informasi lebih lanjut dapat diakses melalui alumni.polinema.ac.id.',
                    'gambar_pendukung' => null,
                    'urutan_bagian' => 3,
                    'dibuat_pada' => $sekarang,
                ],
                [
                    'id' => 74,
                    'id_layanan' => 24,
                    'judul_bagian' => 'Tentang Layanan',
                    'konten' => 'Layanan Beasiswa menyediakan informasi mengenai berbagai program beasiswa bagi mahasiswa Polinema, termasuk KIP Kuliah. Informasi lengkap mengenai persyaratan, tata cara pendaftaran, dan ketentuan setiap beasiswa dapat diakses melalui website beasiswa.polinema.ac.id.',
                    'gambar_pendukung' => null,
                    'urutan_bagian' => 1,
                    'dibuat_pada' => $sekarang,
                ],
                [
                    'id' => 75,
                    'id_layanan' => 24,
                    'judul_bagian' => 'Informasi Beasiswa yang Sedang Dibuka',
                    'konten' => 'Informasi mengenai beasiswa yang sedang dibuka pada periode berjalan dapat dilihat melalui website Beasiswa Polinema di beasiswa.polinema.ac.id.',
                    'gambar_pendukung' => null,
                    'urutan_bagian' => 2,
                    'dibuat_pada' => $sekarang,
                ],
                [
                    'id' => 76,
                    'id_layanan' => 24,
                    'judul_bagian' => 'Persyaratan Umum',
                    'konten' => 'Persyaratan pendaftaran berbeda-beda sesuai dengan ketentuan masing-masing program beasiswa. Secara umum, persyaratan yang perlu diperhatikan meliputi:
1. Memenuhi persyaratan sesuai dengan jenis beasiswa yang dipilih.
2. Melampirkan informasi atau dokumen IPK apabila dipersyaratkan.
3. Melampirkan bukti pengalaman organisasi atau prestasi non-akademik apabila sesuai dengan ketentuan beasiswa.',
                    'gambar_pendukung' => null,
                    'urutan_bagian' => 3,
                    'dibuat_pada' => $sekarang,
                ],
                [
                    'id' => 77,
                    'id_layanan' => 25,
                    'judul_bagian' => 'Tentang Layanan',
                    'konten' => 'Layanan Organisasi Kemahasiswaan menyediakan informasi mengenai organisasi kemahasiswaan intra kampus yang ada di Polinema. Informasi mengenai organisasi kemahasiswaan dapat diperoleh melalui PIC layanan ULT Kemahasiswaan.',
                    'gambar_pendukung' => null,
                    'urutan_bagian' => 1,
                    'dibuat_pada' => $sekarang,
                ],
                [
                    'id' => 78,
                    'id_layanan' => 25,
                    'judul_bagian' => 'Daftar Organisasi Kemahasiswaan',
                    'konten' => 'Organisasi kemahasiswaan di Polinema terdiri atas:

1. Unit Kegiatan Mahasiswa (UKM):
- OPA Ganendra Giri
- LPM Kompen
- Radio PLFM
- Komunikasi Pendidikan (Kompen)
- Usaha Mahasiswa (USMA)
- Seni Theatrisic
- Resimen Mahasiswa (Menwa)
- UKM Olahraga
- Pendidikan dan Penalaran (PP)
- Bhakti Karya Mahasiswa (BKM)
- Kerohanian Islam Polinema (Rispol)
- Keluarga Mahasiswa Katolik (KMK St. Yohanes)
- Kerohanian Kristen Talitakum
- Pasukan Anti Narkotika (PASTI)

2. Himpunan Mahasiswa Jurusan (HMJ):
- Himpunan Mahasiswa Administrasi Niaga (HIMANIA)
- Himpunan Mahasiswa Akuntansi (HMA)
- Himpunan Mahasiswa Elektro (HME)
- Himpunan Mahasiswa Mesin (HMM)
- Himpunan Mahasiswa Teknik Kimia (HMTK)
- Himpunan Mahasiswa Teknik Sipil (HMS)
- Himpunan Mahasiswa Teknologi Informasi (HMTI)

3. Lembaga Tinggi:
- Badan Eksekutif Mahasiswa (BEM Polinema)
- Dewan Perwakilan Mahasiswa (DPM Polinema).',
                    'gambar_pendukung' => null,
                    'urutan_bagian' => 2,
                    'dibuat_pada' => $sekarang,
                ],
                [
                    'id' => 79,
                    'id_layanan' => 25,
                    'judul_bagian' => 'Informasi Lebih Lanjut',
                    'konten' => 'Untuk memperoleh informasi lebih lanjut mengenai organisasi kemahasiswaan, pengguna dapat menghubungi PIC layanan melalui nomor WhatsApp ULT Kemahasiswaan yang tercantum pada halaman ULT Polinema.',
                    'gambar_pendukung' => null,
                    'urutan_bagian' => 3,
                    'dibuat_pada' => $sekarang,
                ],
                [
                    'id' => 80,
                    'id_layanan' => 26,
                    'judul_bagian' => 'Tentang Layanan',
                    'konten' => 'Layanan Pengembangan Mahasiswa menyediakan informasi mengenai berbagai bidang pengembangan kompetensi mahasiswa Polinema. Layanan ini mencakup beberapa bidang yang mendukung pengembangan kemampuan, keterampilan, dan potensi mahasiswa.',
                    'gambar_pendukung' => null,
                    'urutan_bagian' => 1,
                    'dibuat_pada' => $sekarang,
                ],
                [
                    'id' => 81,
                    'id_layanan' => 26,
                    'judul_bagian' => 'Bidang Pengembangan Mahasiswa',
                    'konten' => 'Bidang pengembangan mahasiswa meliputi:
1. Mahasiswa Berprestasi, yaitu bidang yang berkaitan dengan pengembangan dan pencapaian prestasi mahasiswa.
2. Soft Skill, yaitu bidang pengembangan keterampilan nonteknis mahasiswa.
3. Kepemimpinan, yaitu bidang pengembangan kemampuan kepemimpinan mahasiswa.
4. Program Kreativitas Mahasiswa (PKM), yaitu bidang pengembangan kreativitas dan gagasan mahasiswa melalui program PKM.',
                    'gambar_pendukung' => null,
                    'urutan_bagian' => 2,
                    'dibuat_pada' => $sekarang,
                ],
                [
                    'id' => 82,
                    'id_layanan' => 26,
                    'judul_bagian' => 'Informasi Layanan',
                    'konten' => 'Layanan ini menyediakan penjelasan umum mengenai bidang pengembangan mahasiswa. Setiap bidang memiliki kegiatan dan program pengembangan tersendiri.',
                    'gambar_pendukung' => null,
                    'urutan_bagian' => 3,
                    'dibuat_pada' => $sekarang,
                ],
            ];
 // Mengurutkan data berdasarkan ID terkecil hingga terbesar
    usort($data, fn ($a, $b) => $a['id'] <=> $b['id']);

    // Mengubah konten teks menjadi format HTML
    foreach ($data as &$item) {
        $item['konten'] = $this->formatKonten($item['konten']);
    }

    unset($item);

    DB::table('bagian_layanan')->upsert(
        $data,
        ['id'],
        [
            'id_layanan',
            'judul_bagian',
            'konten',
            'gambar_pendukung',
            'urutan_bagian',
        ]
    );
}


private function formatKonten(string $konten): string
{
    $konten = str_replace('\\n', "\n", $konten);
    $barisKonten = preg_split('/\r\n|\r|\n/', $konten);

    $hasil = '';
    $daftarNomor = false;
    $daftarPoin = false;

    foreach ($barisKonten as $baris) {
        $teks = trim($baris);

        if ($teks === '') {
            continue;
        }

        if (preg_match('/^\d+(?:\\\\)?[.)]\s*(.*)$/u', $teks, $cocok)) {
            if ($daftarPoin) {
                $hasil .= '</ul>';
                $daftarPoin = false;
            }

            if (!$daftarNomor) {
                $hasil .= '<ol>';
                $daftarNomor = true;
            }

            $hasil .= '<li>' . e($cocok[1]) . '</li>';
            continue;
        }

        if ($daftarNomor) {
            $hasil .= '</ol>';
            $daftarNomor = false;
        }

        if (preg_match('/^[-•]\s*(.*)$/u', $teks, $cocok)) {
            if (!$daftarPoin) {
                $hasil .= '<ul>';
                $daftarPoin = true;
            }

            $hasil .= '<li>' . e($cocok[1]) . '</li>';
            continue;
        }

        if ($daftarPoin) {
            $hasil .= '</ul>';
            $daftarPoin = false;
        }

        $hasil .= '<p>' . e($teks) . '</p>';
    }

    if ($daftarNomor) {
        $hasil .= '</ol>';
    }

    if ($daftarPoin) {
        $hasil .= '</ul>';
    }

    return $hasil;
}

}