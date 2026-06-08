<?php

namespace Tests\Feature;

use App\Models\Tenant;
use App\Models\User;
use App\Models\Folder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DocumentUploadTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_upload_document()
    {
        Storage::fake('local');
        $this->seed(\Database\Seeders\RoleSeeder::class);

        $tenant = Tenant::create(['name' => 'HyperTech', 'slug' => 'hypertech']);
        $user = User::factory()->create(['tenant_id' => $tenant->id]);
        $user->assignRole('Admin tenant');

        session(['tenant_id' => $tenant->id]);

        $file = UploadedFile::fake()->create('contract.pdf', 100);

        $response = $this->actingAs($user)
            ->post(route('documents.store'), [
                'title' => 'Test Document',
                'file' => $file,
                'tenant' => 'hypertech' // Used by Middleware
            ]);

        $response->assertRedirect(route('documents.index'));
        $this->assertDatabaseHas('documents', ['title' => 'Test Document']);
    }
}
