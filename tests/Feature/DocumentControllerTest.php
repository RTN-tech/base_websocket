<?php

namespace Tests\Feature;

use App\Models\Document;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DocumentControllerTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected User $otherUser;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('documents');
        
        $this->user = User::factory()->create();
        $this->otherUser = User::factory()->create();
    }

    /**
     * Test listing documents racine
     */
    public function test_index_lists_user_documents(): void
    {
        // Créer documents de test
        $doc1 = Document::factory()->create(['cree_par_id' => $this->user->id, 'parent_id' => null]);
        $doc2 = Document::factory()->create(['cree_par_id' => $this->user->id, 'parent_id' => null]);
        $doc3 = Document::factory()->create(['cree_par_id' => $this->otherUser->id, 'parent_id' => null]);

        $response = $this->actingAs($this->user, 'api')
            ->getJson('/api/documents');

        $response->assertStatus(200);
        $response->assertJsonCount(2, 'data.data');
        $response->assertJsonFragment(['id' => $doc1->id]);
        $response->assertJsonFragment(['id' => $doc2->id]);
        $response->assertJsonMissing(['id' => $doc3->id]);
    }

    /**
     * Test création dossier
     */
    public function test_create_folder_success(): void
    {
        $response = $this->actingAs($this->user, 'api')
            ->postJson('/api/documents/folder', [
                'nom' => 'Mon dossier',
                'description' => 'Test dossier',
                'est_public' => false
            ]);

        $response->assertStatus(201);
        $response->assertJsonFragment([
            'nom' => 'Mon dossier',
            'type' => 'dossier',
            'cree_par_id' => $this->user->id
        ]);

        $this->assertDatabaseHas('documents', [
            'nom' => 'Mon dossier',
            'type' => 'dossier',
            'cree_par_id' => $this->user->id
        ]);
    }

    /**
     * Test création dossier sans nom
     */
    public function test_create_folder_requires_nom(): void
    {
        $response = $this->actingAs($this->user, 'api')
            ->postJson('/api/documents/folder', [
                'nom' => ''
            ]);

        $response->assertStatus(422);
        $response->assertJsonFragment(['message' => 'Validation échouée']);
    }

    /**
     * Test création dossier dans un parent inexistant
     */
    public function test_create_folder_invalid_parent(): void
    {
        $response = $this->actingAs($this->user, 'api')
            ->postJson('/api/documents/folder', [
                'nom' => 'Dossier',
                'parent_id' => 999
            ]);

        $response->assertStatus(422);
    }

    /**
     * Test création dossier dans le dossier d'un autre utilisateur
     */
    public function test_create_folder_in_others_folder_denied(): void
    {
        $otherFolder = Document::factory()->create([
            'cree_par_id' => $this->otherUser->id,
            'type' => 'dossier',
            'est_public' => false
        ]);

        $response = $this->actingAs($this->user, 'api')
            ->postJson('/api/documents/folder', [
                'nom' => 'Dossier',
                'parent_id' => $otherFolder->id
            ]);

        $response->assertStatus(403);
    }

    /**
     * Test upload de fichier
     */
    public function test_upload_file_success(): void
    {
        $file = UploadedFile::fake()->create('rapport.pdf', 100);

        $response = $this->actingAs($this->user, 'api')
            ->postJson('/api/documents/upload', [
                'fichiers' => [$file]
            ]);

        $response->assertStatus(201);
        $response->assertJsonFragment(['message' => '1 fichier(s) uploadé(s)']);

        $this->assertDatabaseHas('documents', [
            'nom' => 'rapport',
            'type' => 'fichier',
            'cree_par_id' => $this->user->id
        ]);

        // Vérifier que le fichier est stocké dans le bon répertoire
        $document = Document::where('nom', 'rapport')->first();
        Storage::disk('documents')->assertExists($document->chemin_stockage);
    }

    /**
     * Test upload fichier trop gros
     */
    public function test_upload_file_exceeds_size_limit(): void
    {
        // Créer un mock pour une taille > 100 MB
        $file = UploadedFile::fake()->create('large.pdf', 101 * 1024 * 1024);

        $response = $this->actingAs($this->user, 'api')
            ->postJson('/api/documents/upload', [
                'fichiers' => [$file]
            ]);

        $response->assertStatus(422);
    }

    /**
     * Test upload extension non autorisée
     */
    public function test_upload_file_invalid_extension(): void
    {
        $file = UploadedFile::fake()->create('malware.exe', 100);

        $response = $this->actingAs($this->user, 'api')
            ->postJson('/api/documents/upload', [
                'fichiers' => [$file]
            ]);

        $response->assertStatus(422);
    }

    /**
     * Test afficher document
     */
    public function test_show_document(): void
    {
        $document = Document::factory()->create(['cree_par_id' => $this->user->id]);

        $response = $this->actingAs($this->user, 'api')
            ->getJson('/api/documents/' . $document->id);

        $response->assertStatus(200);
        $response->assertJsonFragment(['id' => $document->id, 'nom' => $document->nom]);
    }

    /**
     * Test afficher document d'un autre utilisateur (privé)
     */
    public function test_show_private_document_of_other_user_denied(): void
    {
        $document = Document::factory()->create([
            'cree_par_id' => $this->otherUser->id,
            'est_public' => false
        ]);

        $response = $this->actingAs($this->user, 'api')
            ->getJson('/api/documents/' . $document->id);

        $response->assertStatus(403);
    }

    /**
     * Test afficher document public d'un autre utilisateur
     */
    public function test_show_public_document_of_other_user(): void
    {
        $document = Document::factory()->create([
            'cree_par_id' => $this->otherUser->id,
            'est_public' => true
        ]);

        $response = $this->actingAs($this->user, 'api')
            ->getJson('/api/documents/' . $document->id);

        $response->assertStatus(200);
    }

    /**
     * Test télécharger fichier
     */
    public function test_download_file(): void
    {
        $document = Document::factory()->create([
            'cree_par_id' => $this->user->id,
            'type' => 'fichier',
            'chemin_stockage' => 'uploads/1/test.pdf',
            'nom_original' => 'report.pdf'
        ]);

        // Créer le fichier
        Storage::disk('documents')->put('uploads/1/test.pdf', 'contenu');

        $response = $this->actingAs($this->user, 'api')
            ->get('/api/documents/' . $document->id . '/download');

        $response->assertStatus(200);
        $response->assertHeader('Content-Disposition');
    }

    /**
     * Test télécharger dossier (non autorisé)
     */
    public function test_download_folder_denied(): void
    {
        $document = Document::factory()->create([
            'cree_par_id' => $this->user->id,
            'type' => 'dossier'
        ]);

        $response = $this->actingAs($this->user, 'api')
            ->get('/api/documents/' . $document->id . '/download');

        $response->assertStatus(403);
    }

    /**
     * Test renommer document
     */
    public function test_rename_document(): void
    {
        $document = Document::factory()->create(['cree_par_id' => $this->user->id]);

        $response = $this->actingAs($this->user, 'api')
            ->patchJson('/api/documents/' . $document->id . '/rename', [
                'nom' => 'Nouveau nom'
            ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('documents', [
            'id' => $document->id,
            'nom' => 'Nouveau nom'
        ]);
    }

    /**
     * Test renommer document d'un autre utilisateur (refusé)
     */
    public function test_rename_others_document_denied(): void
    {
        $document = Document::factory()->create(['cree_par_id' => $this->otherUser->id]);

        $response = $this->actingAs($this->user, 'api')
            ->patchJson('/api/documents/' . $document->id . '/rename', [
                'nom' => 'Nouveau nom'
            ]);

        $response->assertStatus(403);
    }

    /**
     * Test déplacer document
     */
    public function test_move_document(): void
    {
        $folder = Document::factory()->create([
            'cree_par_id' => $this->user->id,
            'type' => 'dossier'
        ]);
        $document = Document::factory()->create(['cree_par_id' => $this->user->id]);

        $response = $this->actingAs($this->user, 'api')
            ->patchJson('/api/documents/' . $document->id . '/move', [
                'parent_id' => $folder->id
            ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('documents', [
            'id' => $document->id,
            'parent_id' => $folder->id
        ]);
    }

    /**
     * Test déplacer vers un dossier inexistant
     */
    public function test_move_to_invalid_folder(): void
    {
        $document = Document::factory()->create(['cree_par_id' => $this->user->id]);

        $response = $this->actingAs($this->user, 'api')
            ->patchJson('/api/documents/' . $document->id . '/move', [
                'parent_id' => 999
            ]);

        $response->assertStatus(422);
    }

    /**
     * Test rechercher documents
     */
    public function test_search_documents(): void
    {
        Document::factory()->create([
            'cree_par_id' => $this->user->id,
            'nom' => 'Rapport Q1'
        ]);
        Document::factory()->create([
            'cree_par_id' => $this->user->id,
            'nom' => 'Budget 2026'
        ]);

        $response = $this->actingAs($this->user, 'api')
            ->getJson('/api/documents/search?q=rapport');

        $response->assertStatus(200);
        $response->assertJsonCount(1, 'data.data');
    }

    /**
     * Test recherche requête trop courte
     */
    public function test_search_minimum_length(): void
    {
        $response = $this->actingAs($this->user, 'api')
            ->getJson('/api/documents/search?q=a');

        $response->assertStatus(400);
    }

    /**
     * Test supprimer document
     */
    public function test_delete_document(): void
    {
        $document = Document::factory()->create(['cree_par_id' => $this->user->id]);

        $response = $this->actingAs($this->user, 'api')
            ->deleteJson('/api/documents/' . $document->id);

        $response->assertStatus(200);
        
        // Vérifier soft delete
        $this->assertSoftDeleted('documents', ['id' => $document->id]);
    }

    /**
     * Test supprimer dossier avec enfants
     */
    public function test_delete_folder_with_children(): void
    {
        $folder = Document::factory()->create([
            'cree_par_id' => $this->user->id,
            'type' => 'dossier'
        ]);
        $child = Document::factory()->create([
            'cree_par_id' => $this->user->id,
            'parent_id' => $folder->id
        ]);

        $response = $this->actingAs($this->user, 'api')
            ->deleteJson('/api/documents/' . $folder->id);

        $response->assertStatus(200);
        
        // Les deux doivent être soft deleted
        $this->assertSoftDeleted('documents', ['id' => $folder->id]);
        $this->assertSoftDeleted('documents', ['id' => $child->id]);
    }

    /**
     * Test supprimer document d'un autre utilisateur (refusé)
     */
    public function test_delete_others_document_denied(): void
    {
        $document = Document::factory()->create(['cree_par_id' => $this->otherUser->id]);

        $response = $this->actingAs($this->user, 'api')
            ->deleteJson('/api/documents/' . $document->id);

        $response->assertStatus(403);
    }

    /**
     * Test accès non authentifié
     */
    public function test_unauthenticated_access_denied(): void
    {
        $response = $this->getJson('/api/documents');
        $response->assertStatus(401);
    }

    /**
     * Test lister contenu dossier avec pagination
     */
    public function test_list_folder_contents_paginated(): void
    {
        $folder = Document::factory()->create([
            'cree_par_id' => $this->user->id,
            'type' => 'dossier'
        ]);

        // Créer 30 documents
        Document::factory()->count(30)->create([
            'cree_par_id' => $this->user->id,
            'parent_id' => $folder->id
        ]);

        $response = $this->actingAs($this->user, 'api')
            ->getJson('/api/documents?parent_id=' . $folder->id . '&per_page=10');

        $response->assertStatus(200);
        $response->assertJsonCount(10, 'data.data');
        $response->assertJsonPath('data.meta.total', 30);
    }

    /**
     * Test répertoire public (est_public=true)
     */
    public function test_public_folder_accessible_to_all(): void
    {
        $publicFolder = Document::factory()->create([
            'cree_par_id' => $this->otherUser->id,
            'type' => 'dossier',
            'est_public' => true
        ]);
        
        $file = Document::factory()->create([
            'cree_par_id' => $this->otherUser->id,
            'parent_id' => $publicFolder->id,
            'est_public' => true
        ]);

        $response = $this->actingAs($this->user, 'api')
            ->getJson('/api/documents?parent_id=' . $publicFolder->id);

        $response->assertStatus(200);
        $response->assertJsonFragment(['id' => $file->id]);
    }
}
