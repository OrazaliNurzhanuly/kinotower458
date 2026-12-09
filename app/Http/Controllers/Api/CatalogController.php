<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Country;
use App\Models\Gender;
use Illuminate\Http\JsonResponse;

/** Справочники: жанры, страны, полы */
class CatalogController extends Controller
{
    /** GET /categories */
    public function categories(): JsonResponse
    {
        $categories = Category::with('parent')->withCount('films')->orderBy('id')->get();

        return response()->json([
            'categories' => $categories->map(fn ($c) => [
                'id' => $c->id,
                'name' => $c->name,
                'parentCategory' => $c->parent ? ['id' => $c->parent->id, 'name' => $c->parent->name] : null,
                'filmCount' => $c->films_count,
            ]),
        ]);
    }

    /** GET /countries */
    public function countries(): JsonResponse
    {
        $countries = Country::withCount('films')->orderBy('id')->get();

        return response()->json([
            'countries' => $countries->map(fn ($c) => [
                'id' => $c->id,
                'name' => $c->name,
                'filmCount' => $c->films_count,
            ]),
        ]);
    }

    /** GET /genders */
    public function genders(): JsonResponse
    {
        return response()->json([
            'genders' => Gender::orderBy('id')->get(['id', 'name']),
        ]);
    }
}
