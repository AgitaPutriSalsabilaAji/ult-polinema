<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Models\Unit;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FaqController extends Controller
{
    public function index(Request $request): View
    {
        $faqCount = Faq::query()
            ->where('status', 'aktif')
            ->count();
        $categories = Unit::query()
            ->join('faq', function (JoinClause $join): void {
                $join->on('faq.id_unit', '=', 'unit.id')
                    ->where('faq.status', 'aktif');
            })
            ->select('unit.id', 'unit.nama_unit')
            ->selectRaw('COUNT(faq.id) as faqs_count')
            ->groupBy('unit.id', 'unit.nama_unit')
            ->orderBy('nama_unit')
            ->get();
        $categoryIds = $categories->modelKeys();

        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'kategori' => ['nullable', 'integer', Rule::in($categoryIds)],
        ]);
        $search = trim($validated['search'] ?? '');
        $selectedCategory = isset($validated['kategori']) ? (int) $validated['kategori'] : null;

        $faqs = Faq::query()
            ->with('unit')
            ->where('status', 'aktif')
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('pertanyaan', 'like', '%'.$search.'%')
                        ->orWhere('jawaban', 'like', '%'.$search.'%');
                });
            })
            ->when($selectedCategory !== null, function (Builder $query) use ($selectedCategory): void {
                $query->where('id_unit', $selectedCategory);
            })
            ->orderBy('id')
            ->paginate(6)
            ->withQueryString();

        return view('user.faq', [
            'faqCount' => $faqCount,
            'faqs' => $faqs,
            'categories' => $categories,
            'search' => $search,
            'selectedCategory' => $selectedCategory,
        ]);
    }
}
