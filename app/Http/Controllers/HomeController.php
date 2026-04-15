<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Formation;
use App\Models\Categorie;
use App\Models\SousCategorie;
use App\Models\User;

class HomeController extends Controller
{
    // ==========================================
    // PAGE ACCUEIL — /
    // ==========================================
public function index()
{
    $formations = Formation::where('statut', 'validee')
                           ->with(['sousCategorie.categorie', 'formateur', 'inscriptions'])
                           ->latest()
                           ->take(6)
                           ->get();

    $categories = Categorie::with('sousCategories')
                           ->withCount(['sousCategories'])
                           ->get();

    $stats = [
        'formations' => Formation::where('statut', 'validee')->count(),
        'apprenants' => User::where('role', 'apprenant')->count(),
        'formateurs' => User::where('role', 'formateur')
                            ->where('statut_formateur', 'approuve')->count(),
    ];

    return view('home', compact('formations', 'categories', 'stats'));
}

    // ==========================================
    // PAGE FORMATIONS — /formations
    // ==========================================
    public function formations(Request $request)
    {
        $query = Formation::where('statut', 'validee')
                          ->with(['sousCategorie.categorie', 'formateur', 'inscriptions']);

        // Filtre par catégorie
        if ($request->filled('categorie')) {
            $query->whereHas('sousCategorie', function($q) use ($request) {
                $q->where('categorie_id', $request->categorie);
            });
        }

        // Filtre par sous-catégorie
        if ($request->filled('sous_categorie')) {
            $query->where('sous_categorie_id', $request->sous_categorie);
        }

        // Filtre par prix
        if ($request->filled('prix')) {
            if ($request->prix === 'gratuit') {
                $query->where('prix', 0);
            } elseif ($request->prix === 'payant') {
                $query->where('prix', '>', 0);
            }
        }

        // Recherche par mot-clé
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('titre', 'like', '%'.$request->search.'%')
                  ->orWhere('description', 'like', '%'.$request->search.'%');
            });
        }

        // Tri
        match($request->tri) {
            'prix_asc'  => $query->orderBy('prix', 'asc'),
            'prix_desc' => $query->orderBy('prix', 'desc'),
            'populaire' => $query->withCount('inscriptions')->orderBy('inscriptions_count', 'desc'),
            default     => $query->latest(),
        };

        $formations   = $query->paginate(9)->withQueryString();
        $categories   = Categorie::withCount('sousCategories')->get();
        $sousCategories = SousCategorie::all();

        return view('formations', compact('formations', 'categories', 'sousCategories'));
    }

    // ==========================================
    // PAGE CATEGORIES — /categories
    // ==========================================
    public function categories()
    {
        $categories = Categorie::with(['sousCategories' => function($q) {
                            $q->withCount(['formations' => function($q) {
                                $q->where('statut', 'validee');
                            }]);
                        }])
                        ->withCount(['sousCategories'])
                        ->get()
                        ->map(function($cat) {
                            $cat->formations_count = $cat->sousCategories->sum('formations_count');
                            return $cat;
                        });

        return view('categories', compact('categories'));
    }
}