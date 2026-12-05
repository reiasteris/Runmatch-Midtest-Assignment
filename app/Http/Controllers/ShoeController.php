<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Shoe;
use Illuminate\Http\Request;

class ShoeController extends Controller
{
    private const SORTS = [
        'name' => 'Brand A to Z',
        'price_asc' => 'Price: low to high',
        'price_desc' => 'Price: high to low',
        'light' => 'Lightest first',
        'score' => 'Highest overall score',
    ];

    /** Shoe catalog with search, filters and sorting. */
    public function index(Request $request)
    {
        $term = $this->text($request, 'q');
        $brandId = $this->text($request, 'brand');
        $category = $this->text($request, 'category');
        $sort = array_key_exists($this->text($request, 'sort'), self::SORTS) ? $this->text($request, 'sort') : 'name';

        $query = Shoe::query()->with('brand')
            ->when($term !== '', function ($q) use ($term) {
                $like = "%{$term}%";
                $q->where(function ($w) use ($like) {
                    $w->where('model', 'like', $like)
                        ->orWhere('category', 'like', $like)
                        ->orWhereHas('brand', fn ($b) => $b->where('name', 'like', $like));
                });
            })
            ->when(ctype_digit($brandId), fn ($q) => $q->where('brand_id', (int) $brandId))
            ->when(in_array($category, Shoe::CATEGORIES, true), fn ($q) => $q->where('category', $category));

        switch ($sort) {
            case 'price_asc':
                $query->orderByRaw('msrp_idr is null')->orderBy('msrp_idr');
                break;
            case 'price_desc':
                $query->orderByRaw('msrp_idr is null')->orderByDesc('msrp_idr');
                break;
            case 'light':
                $query->orderByRaw('weight_g is null')->orderBy('weight_g');
                break;
            case 'score':
                $query->orderByRaw('score is null')->orderByDesc('score');
                break;
            default:
                $query->orderBy(Brand::select('name')->whereColumn('brands.id', 'shoes.brand_id'));
        }

        return view('shoes.index', [
            'shoes' => $query->orderBy('model')->paginate(12)->withQueryString(),
            'brands' => Brand::orderBy('name')->get(),
            'sorts' => self::SORTS,
            'filters' => [
                'q' => $term,
                'brand' => ctype_digit($brandId) ? $brandId : '',
                'category' => in_array($category, Shoe::CATEGORIES, true) ? $category : '',
                'sort' => $sort,
            ],
        ]);
    }

    /** Shoe detail page. */
    public function show(Shoe $shoe)
    {
        $shoe->load('brand');

        return view('shoes.show', [
            'shoe' => $shoe,
            'specs' => $shoe->specList(),
        ]);
    }

    private function text(Request $request, string $key): string
    {
        $value = $request->query($key);

        return is_string($value) ? trim($value) : '';
    }
}
