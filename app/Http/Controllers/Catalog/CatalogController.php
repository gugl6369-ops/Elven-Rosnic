<?php

namespace App\Http\Controllers\Catalog;

use App\Http\Controllers\Controller;
use App\Services\Catalog\CatalogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CatalogController extends Controller
{
    public function show(Request $request, CatalogService $catalogService): Response
    {
        $search = trim((string) $request->query('search', ''));
        $tag = $request->query('tag');
        $tagId = is_numeric($tag) && (int) $tag > 0 ? (int) $tag : null;
        $user = $request->user();
        $plants = $search === ''
            ? $catalogService->getCatalog($user, $tagId)
            : $catalogService->search($search, $user, $tagId);

        return Inertia::render('Catalog/Index', [
            'plant' => $plants,
            'recipe' => $catalogService->getRecipes($search, $user, $tagId),
            'search' => $search,
            'tags' => $catalogService->getTags(),
            'selectedTagId' => $tagId,
        ]);
    }

    public function search(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'tag' => ['nullable', 'integer', 'exists:tag,id'],
        ]);
        $search = trim($data['search'] ?? '');
        $tagId = $data['tag'] ?? null;

        return redirect()->route('catalog.index', array_filter([
            'search' => $search ?: null,
            'tag' => $tagId,
        ]));
    }
}
