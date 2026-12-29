<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeroSlide;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use RuntimeException;

class HeroSlideController extends Controller
{
    public function index(Request $request): View
    {
        $pages = config('hero_pages');
        $selectedPage = $request->query('page', 'home');

        abort_unless(is_string($selectedPage) && array_key_exists($selectedPage, $pages), 404);

        $slides = HeroSlide::query()
            ->where('page_key', $selectedPage)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('admin.hero-slides.index', [
            'slides' => $slides,
            'role' => $request->user()->role,
            'pages' => $pages,
            'selectedPage' => $selectedPage,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'alt_text' => ['required', 'string', 'max:255'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
            'page' => ['required', 'string', Rule::in(array_keys(config('hero_pages')))],
            'sort_order' => ['required', 'integer', 'min:0', 'max:10000'],
        ]);

        $imagePath = $request->file('image')->storePublicly("hero-slides/{$validated['page']}", 'public');

        if ($imagePath === false) {
            throw new RuntimeException('The hero slide image could not be stored.');
        }

        HeroSlide::create([
            'title' => $validated['title'],
            'alt_text' => $validated['alt_text'],
            'image_path' => $imagePath,
            'page_key' => $validated['page'],
            'sort_order' => $validated['sort_order'],
            'is_active' => true,
        ]);

        return redirect()
            ->route('admin.hero-slides.index', ['page' => $validated['page']])
            ->with('status', 'Hero slide uploaded successfully.');
    }

    public function destroy(HeroSlide $heroSlide): RedirectResponse
    {
        $disk = Storage::disk('public');

        if ($disk->exists($heroSlide->image_path) && ! $disk->delete($heroSlide->image_path)) {
            throw new RuntimeException('The hero slide image could not be deleted.');
        }

        $heroSlide->delete();

        return redirect()
            ->route('admin.hero-slides.index', ['page' => $heroSlide->page_key])
            ->with('status', 'Hero slide deleted successfully.');
    }
}
