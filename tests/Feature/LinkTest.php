<?php

namespace Tests\Feature;

use App\Filament\Resources\LinkResource;
use App\Filament\Resources\LinkResource\Pages\CreateLink;
use App\Filament\Resources\LinkResource\Pages\ListLinks;
use App\Models\Link;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class LinkTest extends TestCase
{
    use RefreshDatabase;

    public function test_root_redirects_to_panel(): void
    {
        $this->get('/')->assertRedirect('/app');
    }

    public function test_short_code_is_generated_on_create(): void
    {
        $link = Link::factory()->create();

        $this->assertMatchesRegularExpression('/^[A-Za-z0-9]{6}$/', $link->short_code);
    }

    public function test_redirect_records_click_and_redirects_to_original_url(): void
    {
        $link = Link::factory()->create(['original_url' => 'https://example.com/page']);

        $this->get('/'.$link->short_code, ['REMOTE_ADDR' => '10.0.0.1'])
            ->assertRedirect('https://example.com/page');

        $this->assertDatabaseHas('link_clicks', [
            'link_id' => $link->id,
            'ip_address' => '10.0.0.1',
        ]);
    }

    public function test_unknown_short_code_returns_404(): void
    {
        $this->get('/zzzzzz')->assertNotFound();
        $this->assertDatabaseCount('link_clicks', 0);
    }

    public function test_user_can_create_link(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        Livewire::test(CreateLink::class)
            ->fillForm(['original_url' => 'https://laravel.com/docs'])
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertDatabaseHas('links', [
            'user_id' => $user->id,
            'original_url' => 'https://laravel.com/docs',
        ]);
    }

    public function test_only_http_and_https_urls_are_allowed(): void
    {
        $this->actingAs(User::factory()->create());

        foreach (['ftp://example.com', 'file:///etc/passwd', 'javascript:alert(1)', 'not a url'] as $url) {
            Livewire::test(CreateLink::class)
                ->fillForm(['original_url' => $url])
                ->call('create')
                ->assertHasFormErrors(['original_url']);
        }

        $this->assertDatabaseCount('links', 0);
    }

    public function test_user_sees_only_own_links(): void
    {
        $user = User::factory()->create();
        $own = Link::factory()->for($user)->create();
        $foreign = Link::factory()->create();

        $this->actingAs($user);

        Livewire::test(ListLinks::class)
            ->assertCanSeeTableRecords([$own])
            ->assertCanNotSeeTableRecords([$foreign]);
    }

    public function test_user_cannot_view_foreign_link_stats(): void
    {
        $foreign = Link::factory()->create();

        $this->actingAs(User::factory()->create())
            ->get(LinkResource::getUrl('view', ['record' => $foreign]))
            ->assertNotFound();
    }

    public function test_panel_is_accessible_outside_local_env(): void
    {
        config(['app.env' => 'production']);

        $this->actingAs(User::factory()->create())
            ->get('/app')
            ->assertOk();
    }

    public function test_deleting_link_removes_its_clicks(): void
    {
        $link = Link::factory()->create();
        $link->clicks()->create(['ip_address' => '127.0.0.1']);

        $link->delete();

        $this->assertDatabaseCount('link_clicks', 0);
    }
}
