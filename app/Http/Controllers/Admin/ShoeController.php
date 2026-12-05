<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ShoeRequest;
use App\Models\Brand;
use App\Models\Shoe;
use Illuminate\Http\Request;

class ShoeController extends Controller
{
    public function index(Request $request)
    {
        $term = $request->query('q');
        $term = is_string($term) ? trim($term) : '';
        $brandId = $request->query('brand_id');
        $category = $request->query('category');
        $image = $request->query('image');

        $shoes = Shoe::with('brand')
            ->when($term !== '', function ($query) use ($term) {
                $like = '%' . $term . '%';
                $query->where(function ($w) use ($like) {
                    $w->where('model', 'like', $like)
                        ->orWhereHas('brand', fn ($b) => $b->where('name', 'like', $like));
                });
            })
            ->when(is_string($brandId) && ctype_digit($brandId), fn ($q) => $q->where('brand_id', (int) $brandId))
            ->when(is_string($category) && in_array($category, Shoe::CATEGORIES, true), fn ($q) => $q->where('category', $category))
            ->when($image === 'missing', fn ($q) => $q->where(fn ($w) => $w->whereNull('image_url')->orWhere('image_url', '')))
            ->when($image === 'has', fn ($q) => $q->whereNotNull('image_url')->where('image_url', '!=', ''))
            ->orderBy('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.shoes.index', [
            'shoes' => $shoes,
            'brands' => Brand::orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.shoes.create', [
            'shoe' => new Shoe(),
            'brands' => Brand::orderBy('name')->get(),
        ]);
    }

    public function store(ShoeRequest $request)
    {
        $shoe = Shoe::create($request->validated());

        return redirect()->route('admin.shoes.index')->with('success', "{$shoe->model} is now in the catalog.");
    }

    public function edit(Shoe $shoe)
    {
        return view('admin.shoes.edit', [
            'shoe' => $shoe,
            'brands' => Brand::orderBy('name')->get(),
        ]);
    }

    public function update(ShoeRequest $request, Shoe $shoe)
    {
        $shoe->update($request->validated());

        return redirect()->route('admin.shoes.index')->with('success', "Saved your changes to {$shoe->model}.");
    }

    public function destroy(Shoe $shoe)
    {
        $name = $shoe->model;
        $shoe->delete();   // recommendation history keeps its snapshot (shoe_id becomes NULL)

        return redirect()->route('admin.shoes.index')->with('success', "{$name} was removed from the catalog.");
    }
}
