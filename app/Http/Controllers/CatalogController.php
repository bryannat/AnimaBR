<?php

namespace App\Http\Controllers;

use App\Models\CatalogEntry;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CatalogController extends Controller
{
    public const CATEGORIES = [
        'channels' => 'Canais do YouTube',
        'series' => 'Séries animadas',
        'films' => 'Filmes',
        'shorts' => 'Curtas-metragens',
        'classics' => 'Animações clássicas',
        'comics' => 'Quadrinhos',
        'manga' => 'Mangás brasileiros',
        'dubbers' => 'Dubladores',
        'studios' => 'Estúdios',
        'creators' => 'Criadores e profissionais',
    ];

    public function home()
    {
        $featured = CatalogEntry::where('featured', true)->latest()->take(6)->get();
        $sections = collect(self::CATEGORIES)->map(fn ($label, $type) => [$label, CatalogEntry::where('type', $type)->latest('year')->take(8)->get()]
        )->filter(fn ($section) => $section[1]->isNotEmpty());
        $recent = CatalogEntry::latest()->take(12)->get();

        return view('animabr.home', compact('featured', 'sections', 'recent'));
    }

    public function category(Request $request, string $type)
    {
        abort_unless(isset(self::CATEGORIES[$type]), 404);

        $query = CatalogEntry::query()->where('type', $type);
        foreach (['year', 'genre', 'technique', 'platform', 'studio', 'creator', 'status'] as $filter) {
            if ($request->filled($filter)) {
                $query->where($filter, $request->string($filter)->toString());
            }
        }
        if ($request->filled('q')) {
            $term = '%'.str_replace(['%', '_'], ['\%', '\_'], $request->string('q')->toString()).'%';
            $query->where(fn ($q) => $q->where('title', 'like', $term)->orWhere('summary', 'like', $term));
        }

        $entries = $query->orderByDesc('featured')->orderByDesc('year')->orderBy('title')
            ->paginate($type === 'channels' ? 24 : 18)
            ->withQueryString();
        $filters = [];
        foreach (['year', 'genre', 'technique', 'platform', 'studio', 'creator', 'status'] as $filter) {
            $filters[$filter] = CatalogEntry::where('type', $type)
                ->whereNotNull($filter)->distinct()->orderBy($filter)->pluck($filter)->filter()->values();
        }

        return view('animabr.category', [
            'type' => $type,
            'title' => self::CATEGORIES[$type],
            'entries' => $entries,
            'filters' => $filters,
        ]);
    }

    public function detail(string $type, string $slug)
    {
        abort_unless(isset(self::CATEGORIES[$type]), 404);
        $entry = CatalogEntry::where('type', $type)->where('slug', $slug)->firstOrFail();
        $related = CatalogEntry::where('type', $type)->whereKeyNot($entry->id)->take(6)->get();

        return view('animabr.detail', compact('entry', 'related'));
    }

    public function search(Request $request)
    {
        $term = trim((string) $request->query('q', ''));
        $entries = collect();
        if ($term !== '') {
            $termLike = '%'.str_replace(['%', '_'], ['\%', '\_'], $term).'%';
            $entries = CatalogEntry::where(fn ($q) => $q
                ->where('title', 'like', $termLike)
                ->orWhere('summary', 'like', $termLike)
                ->orWhere('creator', 'like', $termLike)
                ->orWhere('studio', 'like', $termLike)
            )->orderByDesc('verified')->orderBy('title')->paginate(24)->withQueryString();
        }

        return view('animabr.search', compact('entries', 'term'));
    }

    public function timeline()
    {
        $events = CatalogEntry::where('type', 'timeline')->orderBy('year')->get();

        return view('animabr.timeline', compact('events'));
    }

    public function adminIndex(Request $request)
    {
        abort_unless($request->session()->get('animabr_admin'), 403);
        $entries = CatalogEntry::latest()->paginate(30);

        return view('animabr.admin', compact('entries'));
    }

    public function adminStore(Request $request)
    {
        abort_unless($request->session()->get('animabr_admin'), 403);
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'type' => ['required', 'string', 'max:40'],
            'summary' => ['required', 'string', 'max:1000'],
            'description' => ['nullable', 'string'],
            'year' => ['nullable', 'integer', 'min:1800', 'max:2100'],
            'image' => ['nullable', 'url'],
            'accent' => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'status' => ['nullable', 'string', 'max:80'],
            'genre' => ['nullable', 'string', 'max:80'],
            'technique' => ['nullable', 'string', 'max:80'],
            'platform' => ['nullable', 'string', 'max:120'],
            'studio' => ['nullable', 'string', 'max:120'],
            'creator' => ['nullable', 'string', 'max:120'],
            'featured_video' => ['nullable', 'string', 'max:30'],
            'official_url' => ['nullable', 'url:http,https'],
            'social_url' => ['nullable', 'url:http,https'],
            'verified' => ['sometimes', 'accepted'],
            'featured' => ['sometimes', 'accepted'],
        ]);
        $data['slug'] = Str::slug($data['title']).'-'.time();
        $data['verified'] = $request->boolean('verified');
        $data['featured'] = $request->boolean('featured');

        CatalogEntry::create($data);

        return redirect()->route('admin.catalog')->with('success', 'Registro adicionado ao catálogo.');
    }

    public function adminDestroy(Request $request, CatalogEntry $entry)
    {
        abort_unless($request->session()->get('animabr_admin'), 403);
        $entry->delete();

        return redirect()->route('admin.catalog')->with('success', 'Registro excluído.');
    }

    public function adminEdit(Request $request, CatalogEntry $entry)
    {
        abort_unless($request->session()->get('animabr_admin'), 403);

        return view('animabr.admin-edit', compact('entry'));
    }

    public function adminUpdate(Request $request, CatalogEntry $entry)
    {
        abort_unless($request->session()->get('animabr_admin'), 403);
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'type' => ['required', 'string', 'max:40'],
            'summary' => ['required', 'string', 'max:1000'],
            'description' => ['nullable', 'string'],
            'year' => ['nullable', 'integer', 'min:1800', 'max:2100'],
            'image' => ['nullable', 'url'],
            'accent' => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'status' => ['nullable', 'string', 'max:80'],
            'genre' => ['nullable', 'string', 'max:80'],
            'technique' => ['nullable', 'string', 'max:80'],
            'platform' => ['nullable', 'string', 'max:120'],
            'studio' => ['nullable', 'string', 'max:120'],
            'creator' => ['nullable', 'string', 'max:120'],
            'featured_video' => ['nullable', 'string', 'max:30'],
            'official_url' => ['nullable', 'url:http,https'],
            'social_url' => ['nullable', 'url:http,https'],
        ]);
        $data['verified'] = $request->boolean('verified');
        $data['featured'] = $request->boolean('featured');
        $entry->update($data);

        return redirect()->route('admin.catalog')->with('success', 'Registro atualizado.');
    }
}
