<?php

namespace Tests\Feature;

use App\Models\Faq;
use App\Support\SauranData;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AdminFaqCmsTest extends TestCase
{
    public function test_landing_page_loads_default_seeded_faqs_from_database(): void
    {
        $this->assertTrue(Schema::hasTable('app_md_faq'));
        $this->assertSame(5, Faq::query()->count());

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Apa itu SAURAN?');
        $response->assertSee('Kapan batas waktu pengisian penilaian ini?');
    }

    public function test_admin_can_create_update_and_delete_faq_and_landing_page_syncs(): void
    {
        $session = $this->adminSession();

        // Warm landing cache first
        $this->get('/')->assertOk();

        // 1. Create 6th FAQ
        $createRes = $this->withSession($session)->postJson(route('admin.master.faq.store'), [
            'question_faq' => 'Apakah bukti kegiatan bisa berbentuk tautan Google Drive?',
            'answer_faq' => 'Ya, seluruh berkas bukti diunggah menggunakan tautan Google Drive atau dokumen PDF yang dapat diakses tim penilai.',
            'order_faq' => 6,
        ]);

        $createRes->assertStatus(201)
            ->assertJson([
                'success' => true,
                'data' => [
                    'q' => 'Apakah bukti kegiatan bisa berbentuk tautan Google Drive?',
                    'order' => 6,
                ],
            ]);

        $faqId = (int) $createRes->json('data.id');
        $this->assertGreaterThan(0, $faqId);

        // Landing page reflects newly created FAQ immediately
        $this->get('/')
            ->assertOk()
            ->assertSee('Apakah bukti kegiatan bisa berbentuk tautan Google Drive?');

        // 2. Update FAQ
        $updateRes = $this->withSession($session)->putJson(route('admin.master.faq.update', ['id' => $faqId]), [
            'question_faq' => 'Bagaimana format tautan bukti kegiatan?',
            'answer_faq' => 'Gunakan tautan folder Google Drive dengan akses publik baca.',
            'order_faq' => 1,
        ]);

        $updateRes->assertOk()
            ->assertJson([
                'success' => true,
                'data' => [
                    'id' => $faqId,
                    'q' => 'Bagaimana format tautan bukti kegiatan?',
                    'order' => 1,
                ],
            ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Bagaimana format tautan bukti kegiatan?')
            ->assertDontSee('Apakah bukti kegiatan bisa berbentuk tautan Google Drive?');

        // 3. Soft-delete FAQ
        $deleteRes = $this->withSession($session)->deleteJson(route('admin.master.faq.destroy', ['id' => $faqId]));

        $deleteRes->assertOk()->assertJson([
            'success' => true,
            'id' => $faqId,
        ]);

        $this->assertDatabaseHas('app_md_faq', [
            'id_faq' => $faqId,
            'flag_del' => 1,
        ]);

        $this->get('/')
            ->assertOk()
            ->assertDontSee('Bagaimana format tautan bukti kegiatan?');
    }

    public function test_admin_cannot_create_more_than_ten_active_faqs(): void
    {
        $session = $this->adminSession();

        // Seed 5 more to reach cap of 10 active FAQs
        for ($i = 6; $i <= 10; $i++) {
            $this->withSession($session)->postJson(route('admin.master.faq.store'), [
                'question_faq' => "Pertanyaan Tambahan #{$i}",
                'answer_faq' => "Jawaban resmi pertanyaan #{$i}.",
                'order_faq' => $i,
            ])->assertStatus(201);
        }

        $this->assertSame(10, Faq::query()->count());

        // 11th must fail with HTTP 422 even with valid order_faq
        $limitRes = $this->withSession($session)->postJson(route('admin.master.faq.store'), [
            'question_faq' => 'Pertanyaan Ke-11 yang Harus Ditolak',
            'answer_faq' => 'Melebihi batas maksimal 10 pertanyaan.',
            'order_faq' => 10,
        ]);

        $limitRes->assertStatus(422)
            ->assertJson([
                'success' => false,
                'message' => 'Maksimal 10 pertanyaan FAQ yang dapat ditampilkan.',
            ]);
        $this->assertSame(10, Faq::query()->count());

        // Soft-delete 1 FAQ -> frees 1 slot -> creating new FAQ succeeds
        $firstId = (int) Faq::query()->value('id_faq');
        $this->withSession($session)->deleteJson(route('admin.master.faq.destroy', ['id' => $firstId]))
            ->assertOk();

        $this->withSession($session)->postJson(route('admin.master.faq.store'), [
            'question_faq' => 'Pertanyaan Pengganti Slot Ke-10',
            'answer_faq' => 'Dapat disimpan karena kuota kembali tersedia.',
            'order_faq' => 10,
        ])->assertStatus(201);

        $this->assertSame(10, Faq::query()->count());
    }

    public function test_non_admin_users_and_guests_cannot_mutate_faqs_bfla(): void
    {
        $faqId = (int) Faq::query()->value('id_faq');
        $payload = [
            'question_faq' => 'Uji Ilegal',
            'answer_faq' => 'Seharusnya ditolak.',
            'order_faq' => 1,
        ];

        $this->postJson(route('admin.master.faq.store'), $payload)->assertStatus(403);
        $this->putJson(route('admin.master.faq.update', ['id' => $faqId]), $payload)->assertStatus(403);
        $this->deleteJson(route('admin.master.faq.destroy', ['id' => $faqId]))->assertStatus(403);

        $this->withSession($this->asesorSession())->postJson(route('admin.master.faq.store'), $payload)->assertStatus(403);
        $this->withSession($this->kwarranSession())->postJson(route('admin.master.faq.store'), $payload)->assertStatus(403);
    }

    public function test_faq_xss_payload_is_escaped_on_landing_page(): void
    {
        $session = $this->adminSession();

        $this->withSession($session)->postJson(route('admin.master.faq.store'), [
            'question_faq' => 'Pertanyaan <script>alert("xss-q")</script>',
            'answer_faq' => 'Jawaban aman <script>alert("xss-a")</script>',
            'order_faq' => 6,
        ])->assertStatus(201);

        $landing = $this->get('/');
        $landing->assertOk();
        $landing->assertDontSee('<script>alert("xss-q")</script>', false);
        $landing->assertDontSee('<script>alert("xss-a")</script>', false);
        $landing->assertSee('Pertanyaan');
    }

    public function test_landing_page_handles_empty_faq_list_gracefully(): void
    {
        DB::table('app_md_faq')->update(['flag_del' => 1]);
        SauranData::clearLandingCache();

        $response = $this->get('/');
        $response->assertOk();
        $response->assertSee('Belum ada pertanyaan yang dipublikasikan.');
    }

    public function test_admin_master_data_tab_renders_faq_sub_tab(): void
    {
        $response = $this->withSession($this->adminSession())->get('/admin/master_data');

        $response->assertOk();
        $response->assertSee('FAQ');
        $response->assertSee('Daftar Pertanyaan Umum (FAQ)');
        $response->assertSee('Tambah Pertanyaan');
    }
}
