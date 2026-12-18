<?php

namespace Tests\Feature;

use App\Models\Disease;
use App\Models\Scan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CropDoctorWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_farmer_can_register_and_reach_their_dashboard(): void
    {
        $response = $this->post(route('register'), [
            'name' => 'Test Farmer',
            'email' => 'farmer@example.com',
            'password' => 'a-strong-password',
            'password_confirmation' => 'a-strong-password',
        ]);

        $user = User::where('email', 'farmer@example.com')->firstOrFail();

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
        $this->assertSame('farmer', $user->role);
        $this->assertDatabaseHas('users', ['email' => 'farmer@example.com']);
    }

    public function test_a_farmer_can_sign_in_and_sign_out(): void
    {
        $user = User::factory()->create([
            'email' => 'existing@example.com',
            'password' => Hash::make('a-strong-password'),
        ]);

        $this->post(route('login'), [
            'email' => 'existing@example.com',
            'password' => 'a-strong-password',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);

        $this->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_crop_recommendations_render_matches_for_valid_field_details(): void
    {
        $this->actingAs(User::factory()->create());

        $response = $this->post(route('crop-recommendation.recommend'), [
            'soil_type' => 'loamy',
            'season' => 'cool',
            'water_availability' => 'medium',
        ]);

        $response->assertOk()
            ->assertSee('Suggested crops')
            ->assertSee('Wheat')
            ->assertSee('Good match')
            ->assertSee('گندم');
    }

    public function test_a_farmer_cannot_view_another_farmers_scan_result(): void
    {
        $owner = User::factory()->create();
        $otherFarmer = User::factory()->create();
        $scan = Scan::create([
            'user_id' => $owner->id,
            'image_path' => 'crops/leaf.jpg',
            'crop_type' => 'tomato',
            'disease_name' => 'Tomato Early Blight',
            'solution' => 'Consult a local agriculture expert.',
            'confidence' => 75,
            'status' => 'completed',
        ]);

        $this->actingAs($otherFarmer)
            ->get(route('scan.result', $scan))
            ->assertNotFound();
    }

    public function test_a_farmer_cannot_submit_a_non_image_for_analysis(): void
    {
        $this->actingAs(User::factory()->create())
            ->from(route('scan.create'))
            ->post(route('scan.diagnose'), [
                'crop_type' => 'tomato',
                'image' => UploadedFile::fake()->create('notes.txt', 1, 'text/plain'),
            ])
            ->assertRedirect(route('scan.create'))
            ->assertSessionHasErrors('image');

        $this->assertDatabaseCount('scans', 0);
    }

    public function test_a_valid_crop_photo_is_saved_and_returns_an_analysis_result(): void
    {
        if (! extension_loaded('gd')) {
            $this->markTestSkipped('The GD extension is required for crop-photo analysis.');
        }

        Storage::fake('public');
        $farmer = User::factory()->create();

        $response = $this->actingAs($farmer)->post(route('scan.diagnose'), [
            'crop_type' => 'tomato',
            'image' => UploadedFile::fake()->image('leaf.png', 10, 10),
        ]);

        $scan = Scan::firstOrFail();
        $response->assertRedirect(route('scan.result', $scan));
        $this->assertSame('completed', $scan->status);
        Storage::disk('public')->assertExists($scan->image_path);

        $this->get(route('scan.result', $scan))
            ->assertOk()
            ->assertSee($scan->disease_name)
            ->assertSee('Suggested next step');
    }

    public function test_admin_can_create_and_remove_disease_references(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Disease references');

        $this->post(route('diseases.store'), [
            'name' => 'Leaf spot',
            'crop_type' => 'tomato',
            'description' => 'Sample reference description.',
            'solution' => 'Ask a local agriculture expert.',
            'severity' => 'low',
            'prevention' => 'Use clean tools.',
        ])->assertRedirect();

        $disease = Disease::firstOrFail();
        $this->assertDatabaseHas('diseases', ['name' => 'Leaf spot']);

        $this->delete(route('diseases.destroy', $disease))
            ->assertRedirect();

        $this->assertDatabaseMissing('diseases', ['id' => $disease->id]);
    }
}
