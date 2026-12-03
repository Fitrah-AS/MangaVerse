<?php

namespace Tests\Feature;

use App\Models\Bookmark;
use App\Models\ComicComment;
use App\Models\User;
use Database\Seeders\ApiProviderSeeder;
use Database\Seeders\SiteSettingSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class MangaVerseSecurityAndFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(ApiProviderSeeder::class);
        $this->seed(SiteSettingSeeder::class);
    }

    public function test_homepage_and_catalog_render_with_api_mock_for_test(): void
    {
        Http::fake([
            'api.mangadex.org/manga*' => Http::response([
                'data' => [],
                'total' => 0,
            ], 200),
        ]);

        $this->get(route('home'))->assertStatus(200);
        $this->get(route('catalog'))->assertStatus(200);
    }

    public function test_role_access_control_protects_member_and_admin_routes(): void
    {
        $member = User::factory()->create(['role' => 'member', 'is_active' => true]);
        $admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);

        $this->get(route('member.bookmarks.index'))->assertRedirect(route('login'));
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));

        $this->actingAs($member)->get(route('admin.dashboard'))->assertStatus(403);
        $this->actingAs($member)->get(route('member.bookmarks.index'))->assertStatus(200);

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertStatus(200);
    }

    public function test_member_cannot_delete_another_members_bookmark(): void
    {
        $owner = User::factory()->create(['role' => 'member', 'is_active' => true]);
        $attacker = User::factory()->create(['role' => 'member', 'is_active' => true]);

        $bookmark = Bookmark::create([
            'user_id' => $owner->id,
            'provider' => 'mangadex',
            'external_id' => 'sample-comic-1',
            'comic_title' => 'Sample Comic',
            'comic_type' => 'manga',
        ]);

        $this->actingAs($attacker)
            ->delete(route('member.bookmarks.destroy', $bookmark))
            ->assertStatus(403);

        $this->assertDatabaseHas('bookmarks', ['id' => $bookmark->id]);
    }

    public function test_reader_blocks_external_chapters_and_non_readable_providers(): void
    {
        Http::fake([
            'api.mangadex.org/manga/comic-1*' => Http::response([
                'data' => [
                    'id' => 'comic-1',
                    'attributes' => [
                        'title' => ['en' => 'Official External Comic'],
                        'originalLanguage' => 'ja',
                        'status' => 'ongoing',
                        'tags' => [],
                    ],
                    'relationships' => [],
                ],
            ], 200),
            'api.mangadex.org/chapter/ch-ext-1*' => Http::response([
                'data' => [
                    'id' => 'ch-ext-1',
                    'attributes' => [
                        'chapter' => '1',
                        'pages' => 0,
                        'externalUrl' => 'https://mangaplus.shueisha.co.jp/viewer/123',
                        'translatedLanguage' => 'en',
                    ],
                    'relationships' => [
                        ['type' => 'manga', 'id' => 'comic-1'],
                    ],
                ],
            ], 200),
        ]);

        $response = $this->get(route('reader.show', [
            'provider' => 'mangadex',
            'externalId' => 'comic-1',
            'chapterId' => 'ch-ext-1',
        ]));

        $response->assertStatus(200);
        $response->assertSee('Konten Tidak Dapat Ditampilkan di Reader');
        $response->assertSee('Baca di Sumber Resmi');
    }

    public function test_member_can_post_comment_and_cannot_delete_others_comment(): void
    {
        $owner = User::factory()->create(['role' => 'member', 'is_active' => true]);
        $otherMember = User::factory()->create(['role' => 'member', 'is_active' => true]);

        $this->actingAs($owner)
            ->post(route('comments.store'), [
                'provider' => 'local',
                'external_id' => 'komik-tes-1',
                'comic_title' => 'Komik Tes',
                'rating' => 5,
                'body' => 'Ceritanya sangat seru dan gambarnya rapi!',
                'is_spoiler' => false,
            ])
            ->assertRedirect();

        $comment = ComicComment::query()->first();
        $this->assertNotNull($comment);
        $this->assertSame(5, $comment->rating);

        $this->actingAs($otherMember)
            ->delete(route('comments.destroy', $comment))
            ->assertStatus(403);

        $this->actingAs($owner)
            ->delete(route('comments.destroy', $comment))
            ->assertRedirect();

        $this->assertDatabaseMissing('comic_comments', ['id' => $comment->id]);
    }
}
