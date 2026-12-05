<?php

namespace Tests\Feature;

use App\Models\Brand;
use App\Models\RecommendationItem;
use App\Models\Shoe;
use App\Models\User;
use App\Services\RecommendationService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RunMatchTest extends TestCase
{
    use RefreshDatabase;

    private function makeUser(string $role = 'user'): User
    {
        return User::factory()->create(['role' => $role]);
    }

    private function makeShoe(Brand $brand, string $model, array $attrs = []): Shoe
    {
        return Shoe::create(array_merge([
            'brand_id' => $brand->id,
            'model' => $model,
            'category' => 'Daily Trainer',
            'weight_g' => 260,
            'heel_drop_mm' => 8,
            'stack_height_mm' => 40,
            'has_carbon_plate' => false,
            'score' => 85,
            'msrp_idr' => 2500000,
        ], $attrs));
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/preferences')->assertRedirect('/login');
        $this->get('/admin')->assertRedirect('/login');
    }

    public function test_normal_user_cannot_open_admin_area(): void
    {
        $user = $this->makeUser();

        $this->actingAs($user)->get('/admin')->assertForbidden();
        $this->actingAs($user)->get('/admin/shoes')->assertForbidden();
        $this->actingAs($user)->get('/admin/shoes/create')->assertForbidden();
    }

    public function test_admin_is_redirected_from_dashboard_to_admin_dashboard(): void
    {
        $admin = $this->makeUser('admin');

        $this->actingAs($admin)->get('/dashboard')->assertRedirect('/admin');
        $this->actingAs($admin)->get('/admin')->assertOk();
    }

    public function test_registration_cannot_create_an_admin(): void
    {
        $this->post('/register', [
            'name' => 'Sneaky',
            'email' => 'sneaky@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'admin',
        ])->assertRedirect('/dashboard');

        $this->assertSame('user', User::where('email', 'sneaky@example.com')->first()->role);
    }

    public function test_user_cannot_touch_another_users_preference(): void
    {
        $owner = $this->makeUser();
        $other = $this->makeUser();
        $pref = $owner->preferences()->create(['name' => 'Mine']);

        $this->actingAs($owner)->get(route('preferences.edit', $pref))->assertOk();
        $this->actingAs($other)->get(route('preferences.edit', $pref))->assertForbidden();
        $this->actingAs($other)->delete(route('preferences.destroy', $pref))->assertForbidden();
        $this->actingAs($other)->post(route('recommendations.store', $pref))->assertForbidden();
    }

    public function test_preference_name_must_be_unique_per_user(): void
    {
        $user = $this->makeUser();
        $user->preferences()->create(['name' => 'Daily']);

        $this->actingAs($user)->post(route('preferences.store'), ['name' => 'Daily'])
            ->assertSessionHasErrors('name');
    }

    public function test_budget_is_a_hard_filter_and_results_are_ranked(): void
    {
        $user = $this->makeUser();
        $brand = Brand::create(['name' => 'TestBrand']);

        $this->makeShoe($brand, 'Racer', ['category' => 'Racing', 'has_carbon_plate' => true, 'msrp_idr' => 2900000]);
        $this->makeShoe($brand, 'Cruiser', ['category' => 'Daily Trainer', 'msrp_idr' => 2500000]);
        $this->makeShoe($brand, 'Too Expensive', ['category' => 'Racing', 'has_carbon_plate' => true, 'msrp_idr' => 5000000]);

        $pref = $user->preferences()->create([
            'name' => 'Race day', 'purpose' => 'Racing', 'carbon_pref' => 'yes', 'max_budget_idr' => 3000000,
        ]);

        $result = app(RecommendationService::class)->generate($pref);

        $this->assertCount(2, $result['items']);                       // the 5,000,000 shoe is filtered out
        $this->assertSame('Racer', $result['items'][0]['shoe']->model); // best match first
        foreach ($result['items'] as $row) {
            $this->assertGreaterThanOrEqual(0, $row['matching_score']);
            $this->assertLessThanOrEqual(100, $row['matching_score']);
        }
        $this->assertGreaterThan($result['items'][1]['matching_score'], $result['items'][0]['matching_score']);
    }

    public function test_unknown_specs_are_not_treated_as_matches(): void
    {
        $user = $this->makeUser();
        $brand = Brand::create(['name' => 'TestBrand']);
        $this->makeShoe($brand, 'Mystery', ['weight_g' => null]);

        $pref = $user->preferences()->create(['name' => 'Light', 'weight_pref' => 'light']);
        $row = app(RecommendationService::class)->generate($pref)['items'][0];

        $weight = collect($row['breakdown'])->firstWhere('criterion', 'weight');
        $this->assertSame(0.0, (float) $weight['points']);
    }

    public function test_generating_stores_history_that_survives_shoe_deletion(): void
    {
        $user = $this->makeUser();
        $brand = Brand::create(['name' => 'TestBrand']);
        $shoe = $this->makeShoe($brand, 'Keeper');
        $pref = $user->preferences()->create(['name' => 'Any shoe']);

        $this->actingAs($user)->post(route('recommendations.store', $pref))->assertRedirect();

        $this->assertDatabaseCount('recommendations', 1);
        $this->assertDatabaseCount('recommendation_items', 1);

        $shoe->delete();

        $item = RecommendationItem::first();
        $this->assertNull($item->shoe_id);
        $this->assertSame('Keeper', $item->shoe_snapshot['model']);
    }

    public function test_user_cannot_view_another_users_recommendation(): void
    {
        $owner = $this->makeUser();
        $other = $this->makeUser();
        $pref = $owner->preferences()->create(['name' => 'Mine']);

        $this->actingAs($owner)->post(route('recommendations.store', $pref));
        $recommendation = $owner->recommendations()->first();

        $this->actingAs($owner)->get(route('recommendations.show', $recommendation))->assertOk();
        $this->actingAs($other)->get(route('recommendations.show', $recommendation))->assertForbidden();
    }

    public function test_admin_shoe_validation_rejects_duplicate_model_in_same_brand(): void
    {
        $admin = $this->makeUser('admin');
        $brand = Brand::create(['name' => 'TestBrand']);
        $this->makeShoe($brand, 'Duplicate');

        $this->actingAs($admin)->post(route('admin.shoes.store'), [
            'brand_id' => $brand->id,
            'model' => 'Duplicate',
            'category' => 'Racing',
            'has_carbon_plate' => 0,
        ])->assertSessionHasErrors('model');
    }
}
