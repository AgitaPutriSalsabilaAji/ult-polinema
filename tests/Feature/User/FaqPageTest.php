<?php

namespace Tests\Feature\User;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class FaqPageTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('unit', function (Blueprint $table): void {
            $table->increments('id');
            $table->string('nama_unit');
        });

        Schema::create('faq', function (Blueprint $table): void {
            $table->increments('id');
            $table->text('pertanyaan');
            $table->text('jawaban');
            $table->unsignedInteger('id_unit')->nullable();
            $table->string('status', 20)->default('aktif');
            $table->timestamp('dibuat_pada')->nullable();
            $table->timestamp('diperbarui_pada')->nullable();
        });

        Schema::create('layanan', function (Blueprint $table): void {
            $table->increments('id');
            $table->string('nama_layanan');
            $table->unsignedInteger('id_unit')->nullable();
            $table->string('status', 20)->default('aktif');
            $table->text('deskripsi_singkat')->nullable();
        });

        Schema::create('bagian_layanan', function (Blueprint $table): void {
            $table->increments('id');
            $table->unsignedInteger('id_layanan');
            $table->string('gambar_pendukung')->nullable();
            $table->unsignedInteger('urutan_bagian')->default(0);
        });
    }

    public function test_homepage_shows_only_the_first_five_active_faqs_and_links_to_all_faqs(): void
    {
        DB::table('faq')->insert(collect(range(1, 6))
            ->map(fn (int $number): array => [
                'id' => $number,
                'pertanyaan' => 'Pertanyaan '.$number,
                'jawaban' => 'Jawaban '.$number,
                'status' => 'aktif',
            ])
            ->all());

        $response = $this->withoutVite()->get(route('beranda'));

        $response->assertOk()
            ->assertSeeText('Pertanyaan 1')
            ->assertSeeText('Pertanyaan 5')
            ->assertDontSee('Pertanyaan 6')
            ->assertSee('href="'.route('faq.index').'"', false)
            ->assertSeeText('LIHAT SEMUA FAQ');
    }

    public function test_faq_pages_show_eight_ordered_questions_and_navigate_between_pages(): void
    {
        DB::table('faq')->insert(collect(range(1, 17))
            ->map(fn (int $number): array => [
                'id' => $number,
                'pertanyaan' => 'Pertanyaan '.$number,
                'jawaban' => 'Jawaban '.$number,
                'status' => 'aktif',
            ])
            ->all());

        $firstPage = $this->withoutVite()->get(route('faq.index'));

        $firstPage->assertOk()
            ->assertSeeText('Pertanyaan 1')
            ->assertSeeText('Pertanyaan 8')
            ->assertDontSee('faq-card__number', false)
            ->assertDontSee('Pertanyaan 9')
            ->assertSee('href="'.route('faq.index', ['page' => 2]).'"', false)
            ->assertSee('<span class="page-button disabled">‹ Sebelumnya</span>', false);

        $secondPage = $this->withoutVite()->get(route('faq.index', ['page' => 2]));

        $secondPage->assertOk()
            ->assertSeeText('Pertanyaan 9')
            ->assertSeeText('Pertanyaan 16')
            ->assertDontSee('Pertanyaan 8')
            ->assertDontSee('Pertanyaan 17')
            ->assertSeeText('Sebelumnya')
            ->assertSeeText('Selanjutnya')
            ->assertSee('href="'.route('faq.index', ['page' => 1]).'"', false)
            ->assertSee('class="active"', false)
            ->assertSee('href="'.route('faq.index', ['page' => 3]).'"', false);

        $lastPage = $this->withoutVite()->get(route('faq.index', ['page' => 3]));

        $lastPage->assertOk()
            ->assertSeeText('Pertanyaan 17')
            ->assertSee('<span class="page-button disabled">› Selanjutnya</span>', false);
    }

    public function test_category_filter_is_preserved_in_pagination_and_category_links_reset_the_page(): void
    {
        DB::table('unit')->insert([
            ['id' => 1, 'nama_unit' => 'Unit Pertama'],
            ['id' => 2, 'nama_unit' => 'Unit Kedua'],
            ['id' => 3, 'nama_unit' => 'Unit Ketiga'],
        ]);
        DB::table('faq')->insert(collect(range(1, 10))
            ->map(fn (int $number): array => [
                'id' => $number,
                'pertanyaan' => 'Kategori satu '.$number,
                'jawaban' => 'Jawaban '.$number,
                'id_unit' => 1,
                'status' => 'aktif',
            ])
            ->concat(collect(range(11, 15))
                ->map(fn (int $number): array => [
                    'id' => $number,
                    'pertanyaan' => 'Kategori dua '.$number,
                    'jawaban' => 'Jawaban '.$number,
                    'id_unit' => 2,
                    'status' => 'aktif',
                ]))
            ->concat(collect(range(16, 17))
                ->map(fn (int $number): array => [
                    'id' => $number,
                    'pertanyaan' => 'Kategori tiga '.$number,
                    'jawaban' => 'Jawaban '.$number,
                    'id_unit' => 3,
                    'status' => 'aktif',
                ]))
            ->all());

        $response = $this->withoutVite()->get(route('faq.index', [
            'kategori' => 1,
            'page' => 2,
        ]));

        $response->assertOk()
            ->assertSeeText('Semua (17)')
            ->assertSeeText('Unit Pertama (10)')
            ->assertSeeText('Kategori satu 9')
            ->assertSeeText('Kategori satu 10')
            ->assertDontSee('<span>Kategori satu 1</span>', false)
            ->assertDontSee('Kategori dua')
            ->assertSee('href="'.str_replace(
                '&',
                '&amp;',
                route('faq.index', ['kategori' => 1, 'page' => 1])
            ).'"', false)
            ->assertSee('href="'.route('faq.index', ['kategori' => 2]).'"', false)
            ->assertDontSee('kategori=2&amp;page=2');

        $categoryWithFiveFaqs = $this->withoutVite()->get(route('faq.index', [
            'kategori' => 2,
        ]));

        $categoryWithFiveFaqs->assertOk()
            ->assertSeeText('Kategori dua 11')
            ->assertSeeText('Kategori dua 15');

        $categoryWithTwoFaqs = $this->withoutVite()->get(route('faq.index', [
            'kategori' => 3,
        ]));

        $categoryWithTwoFaqs->assertOk()
            ->assertSeeText('Kategori tiga 16')
            ->assertSeeText('Kategori tiga 17');
    }

    public function test_search_and_category_filter_match_database_answers_and_related_unit(): void
    {
        DB::table('unit')->insert([
            ['id' => 1, 'nama_unit' => 'Bagian Keuangan'],
            ['id' => 2, 'nama_unit' => 'Bagian Akademik'],
        ]);
        DB::table('faq')->insert([
            [
                'id' => 1,
                'pertanyaan' => 'Bagaimana cara mengajukan?',
                'jawaban' => 'Lampirkan bukti pembayaran tagihan.',
                'id_unit' => 1,
                'status' => 'aktif',
            ],
            [
                'id' => 2,
                'pertanyaan' => 'Apakah ada biaya lain?',
                'jawaban' => 'Silakan hubungi unit terkait.',
                'id_unit' => 1,
                'status' => 'aktif',
            ],
            [
                'id' => 3,
                'pertanyaan' => 'Cara membayar tagihan akademik?',
                'jawaban' => 'Lihat informasi akademik.',
                'id_unit' => 2,
                'status' => 'aktif',
            ],
            [
                'id' => 4,
                'pertanyaan' => 'Tagihan yang tidak aktif?',
                'jawaban' => 'Bukti tagihan.',
                'id_unit' => 1,
                'status' => 'nonaktif',
            ],
            [
                'id' => 5,
                'pertanyaan' => 'Bagaimana status tagihan?',
                'jawaban' => 'Hubungi unit terkait.',
                'id_unit' => 1,
                'status' => 'aktif',
            ],
        ]);

        $response = $this->withoutVite()->get(route('faq.index', [
            'search' => 'tagihan',
            'kategori' => '1',
        ]));

        $response->assertOk()
            ->assertSeeText('Bagaimana cara mengajukan?')
            ->assertSeeText('Lampirkan bukti pembayaran tagihan.')
            ->assertSeeText('Bagaimana status tagihan?')
            ->assertDontSee('Apakah ada biaya lain?')
            ->assertDontSee('Cara membayar tagihan akademik?')
            ->assertDontSee('Tagihan yang tidak aktif?');
    }

    public function test_search_matches_database_questions_and_answers_and_links_to_the_results(): void
    {
        DB::table('unit')->insert([
            ['id' => 1, 'nama_unit' => 'Unit Keuangan'],
        ]);
        DB::table('faq')->insert([
            [
                'id' => 1,
                'pertanyaan' => 'Bagaimana cara membayar UKT?',
                'jawaban' => 'Gunakan kanal pembayaran resmi.',
                'id_unit' => 1,
                'status' => 'aktif',
            ],
            [
                'id' => 2,
                'pertanyaan' => 'Kapan pembayaran dibuka?',
                'jawaban' => 'Jadwal pembayaran UKT diumumkan setiap semester.',
                'id_unit' => 1,
                'status' => 'aktif',
            ],
            [
                'id' => 3,
                'pertanyaan' => 'Bagaimana cara mengajukan surat?',
                'jawaban' => 'Ajukan melalui layanan akademik.',
                'id_unit' => 1,
                'status' => 'aktif',
            ],
        ]);

        $response = $this->withoutVite()->get(route('faq.index', ['search' => 'UKT']));

        $response->assertOk()
            ->assertSeeText('Bagaimana cara membayar UKT?')
            ->assertSeeText('Jadwal pembayaran UKT diumumkan setiap semester.')
            ->assertDontSee('Bagaimana cara mengajukan surat?')
            ->assertSee('action="'.route('faq.index').'#pertanyaan-umum"', false)
            ->assertSee('id="pertanyaan-umum"', false);
    }

    public function test_categories_only_include_units_with_active_faqs_from_the_database(): void
    {
        DB::table('unit')->insert([
            ['id' => 1, 'nama_unit' => 'Unit Keuangan'],
            ['id' => 2, 'nama_unit' => 'Teknologi dan Sistem Informasi'],
        ]);
        DB::table('faq')->insert([
            [
                'id' => 1,
                'pertanyaan' => 'Bagaimana pembayaran UKT?',
                'jawaban' => 'Gunakan kanal pembayaran resmi.',
                'id_unit' => 1,
                'status' => 'aktif',
            ],
            [
                'id' => 2,
                'pertanyaan' => 'Bagaimana mengakses sistem?',
                'jawaban' => 'Informasi sistem.',
                'id_unit' => 2,
                'status' => 'nonaktif',
            ],
        ]);

        $this->withoutVite()
            ->get(route('faq.index'))
            ->assertOk()
            ->assertSee('Unit Keuangan')
            ->assertDontSee('Teknologi dan Sistem Informasi');
    }

    public function test_category_navigation_shows_dynamic_counts_of_active_faqs(): void
    {
        DB::table('unit')->insert([
            ['id' => 1, 'nama_unit' => 'Akademik'],
            ['id' => 2, 'nama_unit' => 'Kemahasiswaan'],
            ['id' => 3, 'nama_unit' => 'Humas'],
        ]);
        DB::table('faq')->insert([
            [
                'id' => 1,
                'pertanyaan' => 'Pertanyaan akademik satu',
                'jawaban' => 'Jawaban akademik satu',
                'id_unit' => 1,
                'status' => 'aktif',
            ],
            [
                'id' => 2,
                'pertanyaan' => 'Pertanyaan akademik dua',
                'jawaban' => 'Jawaban akademik dua',
                'id_unit' => 1,
                'status' => 'aktif',
            ],
            [
                'id' => 3,
                'pertanyaan' => 'Pertanyaan kemahasiswaan',
                'jawaban' => 'Jawaban kemahasiswaan',
                'id_unit' => 2,
                'status' => 'aktif',
            ],
            [
                'id' => 4,
                'pertanyaan' => 'Pertanyaan humas nonaktif',
                'jawaban' => 'Jawaban humas',
                'id_unit' => 3,
                'status' => 'nonaktif',
            ],
            [
                'id' => 5,
                'pertanyaan' => 'Pertanyaan tanpa kategori',
                'jawaban' => 'Jawaban tanpa kategori',
                'id_unit' => null,
                'status' => 'aktif',
            ],
        ]);

        $firstResponse = $this->withoutVite()->get(route('faq.index'));

        $firstResponse->assertOk()
            ->assertSeeText('Semua (4)')
            ->assertSeeText('Akademik (2)')
            ->assertSeeText('Kemahasiswaan (1)')
            ->assertDontSee('kategori=3');

        DB::table('faq')->insert([
            'id' => 6,
            'pertanyaan' => 'Pertanyaan kemahasiswaan tambahan',
            'jawaban' => 'Jawaban tambahan',
            'id_unit' => 2,
            'status' => 'aktif',
        ]);

        $updatedResponse = $this->withoutVite()->get(route('faq.index'));

        $updatedResponse->assertOk()
            ->assertSeeText('Semua (5)')
            ->assertSeeText('Kemahasiswaan (2)');
    }

    public function test_search_without_matches_shows_search_empty_state(): void
    {
        $this->withoutVite()
            ->get(route('faq.index', ['search' => 'tidak ditemukan']))
            ->assertOk()
            ->assertSeeText('Pertanyaan tidak ditemukan');
    }

    public function test_faq_page_uses_direct_faq_navigation_and_whatsapp_help_link(): void
    {
        $response = $this->withoutVite()->get(route('faq.index'));

        $response->assertOk()
            ->assertSee('ult-navbar--light', false)
            ->assertSee('class="nav-link active"', false)
            ->assertSee('href="'.route('faq.index').'"', false)
            ->assertSee('aria-current="page"', false)
            ->assertSee('href="https://wa.me/6285117479099"', false)
            ->assertSee('target="_blank" rel="noopener noreferrer"', false)
            ->assertDontSee('Kirim E-Ticket')
            ->assertSee('Belum ada pertanyaan yang tersedia.')
            ->assertSee('faq-search-input', false);
    }

    public function test_faq_navbar_link_uses_faq_route_from_other_pages(): void
    {
        $navbar = view('user.navbar', ['theme' => 'light', 'active' => 'home'])->render();

        $this->assertStringContainsString('href="'.route('faq.index').'"', $navbar);
    }
}
