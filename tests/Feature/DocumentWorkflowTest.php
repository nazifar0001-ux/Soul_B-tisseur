<?php

namespace Tests\Feature;

use App\Models\Tenant;
use App\Models\User;
use App\Models\Document;
use App\Models\ShareLink;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DocumentWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected $tenant;
    protected $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(\Database\Seeders\RoleSeeder::class);
        $this->tenant = Tenant::create(['name' => 'HyperTech', 'slug' => 'hypertech']);
        $this->admin = User::factory()->create(['tenant_id' => $this->tenant->id]);
        $this->admin->assignRole('Admin tenant');
        session(['tenant_id' => $this->tenant->id]);
    }

    public function test_admin_can_approve_document()
    {
        $document = Document::create([
            'title' => 'Pending Doc',
            'user_id' => $this->admin->id,
            'tenant_id' => $this->tenant->id,
            'status' => 'draft'
        ]);

        $response = $this->actingAs($this->admin)
            ->post(route('documents.approve', $document));

        $response->assertStatus(302);
        $this->assertEquals('approved', $document->fresh()->status);
    }

    public function test_external_user_can_access_shared_link()
    {
        $document = Document::create([
            'title' => 'Shared Doc',
            'user_id' => $this->admin->id,
            'tenant_id' => $this->tenant->id,
        ]);

        $shareLink = ShareLink::create([
            'document_id' => $document->id,
            'token' => 'secret-token',
            'expires_at' => now()->addDay(),
            'tenant_id' => $this->tenant->id,
        ]);

        $response = $this->get(route('share.show', 'secret-token'));

        $response->assertStatus(200);
        $response->assertSee('Shared Doc');
    }

    public function test_external_user_can_download_shared_document()
    {
        \Illuminate\Support\Facades\Storage::fake('local');
        \Illuminate\Support\Facades\Storage::disk('local')->put('test.pdf', 'fake content');

        $document = Document::create([
            'title' => 'Shared Doc',
            'user_id' => $this->admin->id,
            'tenant_id' => $this->tenant->id,
        ]);

        \App\Models\DocumentVersion::create([
            'document_id' => $document->id,
            'user_id' => $this->admin->id,
            'file_path' => 'test.pdf',
            'file_name' => 'test.pdf',
            'mime_type' => 'application/pdf',
            'file_size' => 1024,
            'version_number' => 1,
            'tenant_id' => $this->tenant->id,
        ]);

        $shareLink = ShareLink::create([
            'document_id' => $document->id,
            'token' => 'secret-token',
            'expires_at' => now()->addDay(),
            'tenant_id' => $this->tenant->id,
        ]);

        $response = $this->get(route('share.download', 'secret-token'));

        $response->assertStatus(200);
    }
}
