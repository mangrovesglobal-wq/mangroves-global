<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PortfolioProject;

class PortfolioProjectApiController extends Controller
{
    /**
     * List active portfolio projects for the Creative work grid.
     * GET /api/portfolio-projects
     */
    public function index()
    {
        $projects = PortfolioProject::where('is_active', true)
            ->orderBy('column_index')
            ->orderBy('sort_order')
            ->get([
                'id', 'title', 'category', 'slug', 'image', 'tone', 'shape',
                'column_index', 'sort_order', 'link', 'feature_in_hero',
            ]);

        return response()->json(['data' => $projects]);
    }

    /**
     * Return case study content for a single project by slug.
     * GET /api/portfolio-projects/{slug}
     */
    public function show(string $slug)
    {
        $project = PortfolioProject::where('slug', $slug)
            ->where('is_active', true)
            ->first([
                'id', 'title', 'category', 'slug', 'subtitle', 'overview',
                'services_provided', 'client_name', 'year',
                'hero_image', 'gallery_images',
                'meta_title', 'meta_description', 'focus_keyword', 'og_image',
            ]);

        if (!$project) {
            return response()->json(['data' => null], 404);
        }

        return response()->json(['data' => $project]);
    }
}
