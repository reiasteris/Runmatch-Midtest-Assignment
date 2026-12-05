<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\Shoe;
use App\Models\User;
use App\Support\MatchExplainer;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Covers the pieces added by the UI/UX redesign: public catalog, safe links, results page, explainer. */
class RedesignTest extends TestCase
{
    use RefreshDatabase;

    private function shoe(Brand $brand, string $model, array $attrs = []): Shoe
    {
        return Shoe::create(array_merge([
            'brand_id' => $brand->id,
            'model' => $model,
            'category' => 'Daily Trainer',
            'has_carbon_plate' => false,
            'msrp_idr' => 2000000,
        ], $attrs));
    }

    public function test_catalog_and_shoe_pages_are_open_to_guests(): void
    {
        $brand = Brand::create(['name' => 'TestBrand']);
        $shoe = $this->shoe($brand, 'Cruiser');

        $this->get('/shoes')->assertOk()->assertSee('Cruiser');
        $this->get(route('shoes.show', $shoe))->assertOk()->assertSee('Cruiser');
    }

    public function test_catalog_search_finds_by_brand_model_and_category(): void
    {
        $nike = Brand::create(['name' => 'Zoomco']);
        $other = Brand::create(['name' => 'Otherco']);
        $this->shoe($nike, 'Streaker', ['category' => 'Racing']);
        $this->shoe($other, 'Plodder', ['category' => 'Trail']);

        $this->get('/shoes?q=Streaker')->assertSee('Streaker')->assertDontSee('Plodder');
        $this->get('/shoes?q=Otherco')->assertSee('Plodder')->assertDontSee('Streaker');
        $this->get('/shoes?category=Trail')->assertSee('Plodder')->assertDontSee('Streaker');
    }

    public function test_shoe_page_only_shows_real_http_links(): void
    {
        $brand = Brand::create(['name' => 'TestBrand']);
        $unsafe = $this->shoe($brand, 'Unsafe', ['product_url' => 'javascript:alert(1)']);
        $safe = $this->shoe($brand, 'Safe', ['official_url' => 'https://example.com/safe-shoe']);

        $this->get(route('shoes.show', $unsafe))
            ->assertOk()
            ->assertDontSee('javascript:alert')
            ->assertDontSee('Find this shoe in a store');

        $this->get(route('shoes.show', $safe))
            ->assertOk()
            ->assertSee('View official product page')
            ->assertSee('https://example.com/safe-shoe');
    }

    public function test_admin_cannot_save_links_that_are_not_http(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $brand = Brand::create(['name' => 'TestBrand']);

        $this->actingAs($admin)->post(route('admin.shoes.store'), [
            'brand_id' => $brand->id,
            'model' => 'Linky',
            'category' => 'Racing',
            'has_carbon_plate' => 0,
            'image_url' => 'javascript:alert(1)',
        ])->assertSessionHasErrors('image_url');
    }

    public function test_results_page_renders_cards_and_can_filter_by_brand(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $this->shoe(Brand::create(['name' => 'AcmeOne']), 'AlphaRunner');
        $this->shoe(Brand::create(['name' => 'AcmeTwo']), 'BetaRunner');
        $pref = $user->preferences()->create(['name' => 'Anything']);

        $this->actingAs($user)->post(route('recommendations.store', $pref));
        $recommendation = $user->recommendations()->first();

        $this->actingAs($user)->get(route('recommendations.show', $recommendation))
            ->assertOk()->assertSee('AlphaRunner')->assertSee('BetaRunner');

        $this->actingAs($user)->get(route('recommendations.show', [$recommendation, 'brand' => 'AcmeOne']))
            ->assertOk()->assertSee('AlphaRunner')->assertDontSee('BetaRunner');
    }

    public function test_preference_form_can_save_and_go_straight_to_results(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $this->shoe(Brand::create(['name' => 'AcmeOne']), 'AlphaRunner');

        $response = $this->actingAs($user)->post(route('preferences.store'), [
            'name' => 'Quick one',
            'after' => 'recommend',
        ]);

        $recommendation = $user->recommendations()->first();
        $this->assertNotNull($recommendation);
        $response->assertRedirect(route('recommendations.show', $recommendation));
    }

    public function test_explainer_never_claims_a_match_for_a_missing_spec(): void
    {
        $explained = MatchExplainer::explain(
            ['weight_pref' => 'light'],
            ['category' => 'Daily Trainer', 'weight_g' => null],
            [['criterion' => 'weight', 'ratio' => 0.0], ['criterion' => 'score', 'ratio' => 0.0]],
        );

        $weight = collect($explained['criteria'])->firstWhere('key', 'weight');

        $this->assertSame('unknown', $weight['status']);
        $this->assertStringContainsString("couldn't count", $explained['summary']);
    }

    public function test_explainer_reports_strong_matches_and_skipped_criteria(): void
    {
        $explained = MatchExplainer::explain(
            ['purpose' => 'Racing'],
            ['category' => 'Racing', 'score' => 90],
            [['criterion' => 'purpose', 'ratio' => 1.0], ['criterion' => 'score', 'ratio' => 0.9]],
        );

        $this->assertStringContainsString('is the kind of shoe you asked for', $explained['summary']);
        $this->assertContains('Cushioning', $explained['skipped']);
        $this->assertNotContains('Running purpose', $explained['skipped']);
    }
}
