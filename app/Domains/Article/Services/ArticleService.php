<?php

namespace App\Domains\Article\Services;

use App\Domains\Article\Repositories\ArticleRepository;
use App\Domains\ArticleEquipement\Services\ArticleEquipementService;
use App\Services\BaseService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Exception;

class ArticleService extends BaseService
{
    public function __construct(ArticleRepository $repository, protected ArticleEquipementService $articleEquipementService)
    {
        parent::__construct($repository);
    }

    public function saveArticle(array $validated): array
    {
        DB::beginTransaction();

        try {
            $article = $this->repository->create($this->extractArticle($validated));

            if ($validated['type_article'] === 'Equipement') {
                $equipementData = $this->prepareEquipementData($validated, $article->id);
                $this->articleEquipementService->getRepository()->create($equipementData);
            }

            DB::commit();
            Log::info('Article et Equipement créés avec succès', ['id' => $article->id]);

            return $this->successResponse('L\'article a été enregistré avec succès', $article);

        } catch (Exception $e) {
            DB::rollBack();
            Log::error('Erreur saveArticle: ' . $e->getMessage());
            return $this->errorResponse('Erreur lors de la création complète de l\'article', $e);
        }
    }

    private function extractArticle(array $validated): array
    {
        return [
            'nom_article' => $validated['nom_article'],
            'type_article' => $validated['type_article'],
            'categorie' => $validated['categorie'],
            'unite_mesure' => $validated['unite_mesure'] ?? null,
            'description' => $validated['description'] ?? null,
            'actif' => true,
        ];
    }

    private function prepareEquipementData(array $validated, int $articleId): array
    {
        $articleFields = [
            'nom_article',
            'type_article',
            'categorie',
            'unite_mesure',
            'description'];

        $equipementData = collect($validated)
                        ->except($articleFields)
                        ->toArray();
        $equipementData['article_id'] = $articleId;

        return $equipementData;
    }
}