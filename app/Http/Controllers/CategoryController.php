<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $query = Category::withCount('letters');

        // Search functionality
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('name', 'LIKE', '%' . $searchTerm . '%')
                  ->orWhere('description', 'LIKE', '%' . $searchTerm . '%');
            });
        }

        // Filter by status (active/empty categories)
        if ($request->filled('status')) {
            switch ($request->status) {
                case 'active':
                    $query->has('letters');
                    break;
                case 'empty':
                    $query->doesntHave('letters');
                    break;
                // 'all' doesn't need any additional filtering
            }
        }

        // Sorting functionality
        $sort = $request->get('sort', 'name');
        switch ($sort) {
            case 'name':
                $query->orderBy('name', 'asc');
                break;
            case 'name_desc':
                $query->orderBy('name', 'desc');
                break;
            case 'letters_count':
                $query->orderBy('letters_count', 'asc');
                break;
            case 'letters_count_desc':
                $query->orderBy('letters_count', 'desc');
                break;
            case 'created_at':
                $query->orderBy('created_at', 'desc');
                break;
            case 'created_at_desc':
                $query->orderBy('created_at', 'asc');
                break;
            default:
                $query->orderBy('name', 'asc');
        }

        // Pagination with query parameters preserved
        $categories = $query->paginate(10)->withQueryString();

        // Get statistics - PERBAIKAN DI SINI
        $stats = [
            'total' => Category::count(),
            'active' => Category::has('letters')->count(),
            'empty' => Category::doesntHave('letters')->count(),
            // OPSI 1: Menggunakan withCount dan sum
            'total_letters' => Category::withCount('letters')->get()->sum('letters_count'),
            
            // OPSI 2: Menggunakan query langsung ke tabel letters (lebih efisien)
            // 'total_letters' => DB::table('letters')->count(),
            
            // OPSI 3: Menggunakan relationship sum (jika ingin lebih spesifik)
            // 'total_letters' => Category::withCount('letters')->sum('letters_count'),
        ];

        return view('categories.index', compact('categories', 'stats'));
    }

    // ... rest of the methods remain the same
    
    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|unique:categories|max:255|string',
            'description' => 'nullable|string|max:1000',
            'color' => 'required|regex:/^#[a-fA-F0-9]{6}$/'
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.unique' => 'Nama kategori sudah digunakan.',
            'name.max' => 'Nama kategori maksimal 255 karakter.',
            'color.required' => 'Warna kategori wajib dipilih.',
            'color.regex' => 'Format warna tidak valid. Gunakan format hex (#RRGGBB).',
            'description.max' => 'Deskripsi maksimal 1000 karakter.'
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            Category::create([
                'name' => trim($request->name),
                'description' => $request->description ? trim($request->description) : null,
                'color' => $request->color
            ]);

            return redirect()->route('categories.index')
                ->with('success', 'Kategori "' . $request->name . '" berhasil ditambahkan.');
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan saat menyimpan kategori.')
                        ->withInput();
        }
    }

    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|unique:categories,name,' . $category->id . '|max:255|string',
            'description' => 'nullable|string|max:1000',
            'color' => 'required|regex:/^#[a-fA-F0-9]{6}$/'
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.unique' => 'Nama kategori sudah digunakan.',
            'name.max' => 'Nama kategori maksimal 255 karakter.',
            'color.required' => 'Warna kategori wajib dipilih.',
            'color.regex' => 'Format warna tidak valid. Gunakan format hex (#RRGGBB).',
            'description.max' => 'Deskripsi maksimal 1000 karakter.'
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        try {
            $oldName = $category->name;
            
            $category->update([
                'name' => trim($request->name),
                'description' => $request->description ? trim($request->description) : null,
                'color' => $request->color
            ]);

            return redirect()->route('categories.index')
                ->with('success', 'Kategori "' . $oldName . '" berhasil diupdate menjadi "' . $request->name . '".');
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan saat mengupdate kategori.')
                        ->withInput();
        }
    }

    public function destroy(Category $category)
    {
        try {
            // Check if category has letters
            $lettersCount = $category->letters()->count();
            
            if ($lettersCount > 0) {
                return back()->with('error', 
                    'Kategori "' . $category->name . '" tidak dapat dihapus karena masih memiliki ' . $lettersCount . ' surat.');
            }

            $categoryName = $category->name;
            $category->delete();

            return redirect()->route('categories.index')
                ->with('success', 'Kategori "' . $categoryName . '" berhasil dihapus.');
                
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan saat menghapus kategori.');
        }
    }

    /**
     * Reset all filters and redirect to clean index page
     */
    public function resetFilters()
    {
        return redirect()->route('categories.index');
    }

    /**
     * Bulk delete categories (for future enhancement)
     */
    public function bulkDelete(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'category_ids' => 'required|array',
            'category_ids.*' => 'exists:categories,id'
        ]);

        if ($validator->fails()) {
            return back()->with('error', 'Data kategori tidak valid.');
        }

        try {
            $categoryIds = $request->category_ids;
            
            // Check if any selected categories have letters
            $categoriesWithLetters = Category::whereIn('id', $categoryIds)
                ->has('letters')
                ->pluck('name')
                ->toArray();

            if (!empty($categoriesWithLetters)) {
                return back()->with('error', 
                    'Kategori berikut tidak dapat dihapus karena masih memiliki surat: ' . 
                    implode(', ', $categoriesWithLetters));
            }

            // Delete categories that don't have letters
            $deletedCount = Category::whereIn('id', $categoryIds)
                ->doesntHave('letters')
                ->delete();

            if ($deletedCount > 0) {
                return redirect()->route('categories.index')
                    ->with('success', $deletedCount . ' kategori berhasil dihapus.');
            } else {
                return back()->with('info', 'Tidak ada kategori yang dapat dihapus.');
            }

        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan saat menghapus kategori.');
        }
    }

    /**
     * Export categories to CSV (for future enhancement)
     */
    public function export(Request $request)
    {
        $query = Category::withCount('letters');

        // Apply same filters as index
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('name', 'LIKE', '%' . $searchTerm . '%')
                  ->orWhere('description', 'LIKE', '%' . $searchTerm . '%');
            });
        }

        if ($request->filled('status')) {
            switch ($request->status) {
                case 'active':
                    $query->has('letters');
                    break;
                case 'empty':
                    $query->doesntHave('letters');
                    break;
            }
        }

        $categories = $query->orderBy('name')->get();

        $filename = 'categories_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($categories) {
            $file = fopen('php://output', 'w');
            
            // Add BOM for proper UTF-8 encoding in Excel
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            // CSV headers
            fputcsv($file, ['No', 'Nama Kategori', 'Deskripsi', 'Warna', 'Jumlah Surat', 'Tanggal Dibuat']);

            foreach ($categories as $index => $category) {
                fputcsv($file, [
                    $index + 1,
                    $category->name,
                    $category->description ?? '-',
                    $category->color,
                    $category->letters_count,
                    $category->created_at->format('d/m/Y H:i')
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}