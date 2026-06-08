<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\ShortUrl;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class UrlShortenerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\SuperAdminSeeder::class);
    }

    public function test_member_and_admin_can_create_short_urls(): void
    {
        $company = Company::factory()->create(['name' => 'Test Co']);
        $admin = User::factory()->create(['role'=>'Admin','company_id'=>$company->id]);
        $member = User::factory()->create(['role'=>'Member','company_id'=>$company->id]);

        $this->actingAs($admin)
            ->post(route('short-urls.store'), ['long_url' => '[laravel.com](https://laravel.com)'])
            ->assertSessionHas('status');

        $this->assertDatabaseCount('short_urls', 1);

        $this->actingAs($member)
            ->post(route('short-urls.store'), ['long_url' => '[example.com](https://example.com)'])
            ->assertSessionHas('status');

        $this->assertDatabaseCount('short_urls', 2);
    }

    public function test_superadmin_cannot_create_short_urls(): void
    {
        $super = User::where('role','SuperAdmin')->first();
        $this->actingAs($super)
            ->post(route('short-urls.store'), ['long_url' => '[google.com](https://google.com)'])
            ->assertForbidden();
    }

    public function test_admin_sees_company_urls_only(): void
    {
        $a = Company::factory()->create(['name' => 'A']);
        $b = Company::factory()->create(['name' => 'B']);
        $adminA = User::factory()->create(['role'=>'Admin','company_id'=>$a->id]);
        $adminB = User::factory()->create(['role'=>'Admin','company_id'=>$b->id]);
        ShortUrl::factory()->create(['company_id'=>$a->id,'user_id'=>$adminA->id]);
        ShortUrl::factory()->create(['company_id'=>$b->id,'user_id'=>$adminB->id]);

        $res = $this->actingAs($adminA)->get(route('dashboard'));
        $res->assertSee($a->name);
        $res->assertDontSee($b->name);
    }

    public function test_member_sees_own_urls_only(): void
    {
        $c = Company::factory()->create();
        $member1 = User::factory()->create(['role'=>'Member','company_id'=>$c->id,'name'=>'M1']);
        $member2 = User::factory()->create(['role'=>'Member','company_id'=>$c->id,'name'=>'M2']);
        ShortUrl::factory()->create(['company_id'=>$c->id,'user_id'=>$member1->id,'long_url'=>'[a.test](https://a.test)']);
        ShortUrl::factory()->create(['company_id'=>$c->id,'user_id'=>$member2->id,'long_url'=>'[b.test](https://b.test)']);

        $res = $this->actingAs($member1)->get(route('dashboard'));
        $res->assertSee('[a.test](https://a.test)');
        $res->assertDontSee('[b.test](https://b.test)');
    }

    public function test_public_redirect_resolves(): void
    {
        $c = Company::factory()->create();
        $u = User::factory()->create(['role'=>'Admin','company_id'=>$c->id]);
        $s = ShortUrl::factory()->create(['company_id'=>$c->id,'user_id'=>$u->id,'long_url'=>'[example.com](https://example.com)','code'=>Str::random(7)]);

        $this->get('/s/'.$s->code)->assertRedirect('[example.com](https://example.com)');
    }
}
