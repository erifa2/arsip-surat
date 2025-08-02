<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Letter;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Response;

class UserLetterController extends Controller
{
    /**
     * Display a listing of letters for users (read-only)
     */
    public function index(Request $request)
    {
        $query = Letter::with(['category', 'creator'])
            ->where('status', '!=', 'draft'); // Users can't see draft letters

        // Search functionality
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // Filter by category
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        // Filter by type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Filter by priority
        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Date range filter
        if ($request->filled('date_from')) {
            $query->where('letter_date', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->where('letter_date', '<=', $request->date_to);
        }

        // Sort options
        $sortBy = $request->get('sort_by', 'letter_date');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $letters = $query->paginate(15)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('user.letters.index', compact('letters', 'categories'));
    }

    /**
     * Display the specified letter
     */
    public function show(Letter $letter)
    {
        // Users can't see draft letters
        if ($letter->status === 'draft') {
            abort(403, 'You do not have permission to view this letter.');
        }

        $letter->load(['category', 'creator', 'updater']);
        
        return view('user.letters.show', compact('letter'));
    }

    /**
     * Download letter file
     */
    public function download(Letter $letter)
    {
        // Users can't download draft letters
        if ($letter->status === 'draft') {
            abort(403, 'You do not have permission to download this letter.');
        }

        if (!$letter->file_path || !Storage::exists($letter->file_path)) {
            return back()->with('error', 'File not found.');
        }

        return Storage::download($letter->file_path, $letter->file_name);
    }

    /**
     * Get letters by category (AJAX)
     */
    public function getByCategory(Request $request)
    {
        $categoryId = $request->get('category_id');
        
        $letters = Letter::with(['category', 'creator'])
            ->where('status', '!=', 'draft')
            ->when($categoryId, function ($query) use ($categoryId) {
                return $query->where('category_id', $categoryId);
            })
            ->orderBy('letter_date', 'desc')
            ->paginate(15);

        return response()->json($letters);
    }

    /**
     * Search letters (AJAX)
     */
    public function search(Request $request)
    {
        $searchTerm = $request->get('q');
        
        $letters = Letter::with(['category', 'creator'])
            ->where('status', '!=', 'draft')
            ->search($searchTerm)
            ->orderBy('letter_date', 'desc')
            ->paginate(15);

        return response()->json($letters);
    }

    /**
     * Get recent letters
     */
    public function recent(Request $request)
    {
        $limit = $request->get('limit', 10);
        
        $letters = Letter::with(['category', 'creator'])
            ->where('status', '!=', 'draft')
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();

        if ($request->expectsJson()) {
            return response()->json($letters);
        }

        return view('user.letters.recent', compact('letters'));
    }

    /**
     * Get letters by type
     */
    public function byType(Request $request, $type)
    {
        if (!in_array($type, ['incoming', 'outgoing'])) {
            abort(404);
        }

        $letters = Letter::with(['category', 'creator'])
            ->where('type', $type)
            ->where('status', '!=', 'draft')
            ->orderBy('letter_date', 'desc')
            ->paginate(15);

        return view('user.letters.by-type', compact('letters', 'type'));
    }

    /**
     * Get letters by priority
     */
    public function byPriority(Request $request, $priority)
    {
        if (!in_array($priority, ['low', 'normal', 'high', 'urgent'])) {
            abort(404);
        }

        $letters = Letter::with(['category', 'creator'])
            ->where('priority', $priority)
            ->where('status', '!=', 'draft')
            ->orderBy('letter_date', 'desc')
            ->paginate(15);

        return view('user.letters.by-priority', compact('letters', 'priority'));
    }

    /**
     * Get letters statistics
     */
    public function getStats(Request $request)
    {
        $stats = [
            'total_letters' => Letter::where('status', '!=', 'draft')->count(),
            'incoming_letters' => Letter::where('type', 'incoming')->where('status', '!=', 'draft')->count(),
            'outgoing_letters' => Letter::where('type', 'outgoing')->where('status', '!=', 'draft')->count(),
            'recent_letters' => Letter::where('status', '!=', 'draft')
                ->where('created_at', '>=', now()->subDays(7))
                ->count(),
            'by_priority' => [
                'urgent' => Letter::where('priority', 'urgent')->where('status', '!=', 'draft')->count(),
                'high' => Letter::where('priority', 'high')->where('status', '!=', 'draft')->count(),
                'normal' => Letter::where('priority', 'normal')->where('status', '!=', 'draft')->count(),
                'low' => Letter::where('priority', 'low')->where('status', '!=', 'draft')->count(),
            ],
            'by_status' => [
                'sent' => Letter::where('status', 'sent')->count(),
                'received' => Letter::where('status', 'received')->count(),
                'archived' => Letter::where('status', 'archived')->count(),
            ],
        ];

        if ($request->expectsJson()) {
            return response()->json($stats);
        }

        return view('user.letters.stats', compact('stats'));
    }
}