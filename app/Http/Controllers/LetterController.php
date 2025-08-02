<?php

namespace App\Http\Controllers;

use App\Models\Letter;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\LettersExport;

class LetterController extends Controller
{
    public function index(Request $request)
    {
        $query = Letter::with(['category', 'creator']);

        // Search
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // Filter by type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Filter by priority
        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Sort
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $letters = $query->paginate(10)->withQueryString();
        $categories = Category::all();

        return view('letters.index', compact('letters', 'categories'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('letters.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'letter_number' => 'required|unique:letters',
            'type' => 'required|in:incoming,outgoing',
            'subject' => 'required|max:255',
            'sender' => 'nullable|max:255',
            'recipient' => 'nullable|max:255',
            'letter_date' => 'required|date',
            'received_date' => 'nullable|date',
            'category_id' => 'nullable|exists:categories,id',
            'priority' => 'required|in:low,normal,high,urgent',
            'status' => 'required|in:draft,sent,received,archived',
            'content' => 'nullable',
            'notes' => 'nullable',
            'file' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240'
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $data = $request->only([
            'letter_number', 'type', 'subject', 'sender', 'recipient',
            'letter_date', 'received_date', 'category_id', 'priority',
            'status', 'content', 'notes'
        ]);

        $data['created_by'] = auth()->id();

        // Handle file upload
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('letters', $filename, 'public');
            
            $data['file_path'] = $path;
            $data['file_name'] = $file->getClientOriginalName();
            $data['file_size'] = $file->getSize();
        }

        Letter::create($data);

        return redirect()->route('letters.index')
            ->with('success', 'Surat berhasil ditambahkan.');
    }

    public function show(Letter $letter)
    {
        $letter->load(['category', 'creator', 'updater']);
        return view('letters.show', compact('letter'));
    }

    public function edit(Letter $letter)
    {
        $categories = Category::all();
        return view('letters.edit', compact('letter', 'categories'));
    }

    public function update(Request $request, Letter $letter)
    {
        $validator = Validator::make($request->all(), [
            'letter_number' => 'required|unique:letters,letter_number,' . $letter->id,
            'type' => 'required|in:incoming,outgoing',
            'subject' => 'required|max:255',
            'sender' => 'nullable|max:255',
            'recipient' => 'nullable|max:255',
            'letter_date' => 'required|date',
            'received_date' => 'nullable|date',
            'category_id' => 'nullable|exists:categories,id',
            'priority' => 'required|in:low,normal,high,urgent',
            'status' => 'required|in:draft,sent,received,archived',
            'content' => 'nullable',
            'notes' => 'nullable',
            'file' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240'
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $data = $request->only([
            'letter_number', 'type', 'subject', 'sender', 'recipient',
            'letter_date', 'received_date', 'category_id', 'priority',
            'status', 'content', 'notes'
        ]);

        $data['updated_by'] = auth()->id();

        // Handle file upload
        if ($request->hasFile('file')) {
            // Delete old file
            if ($letter->file_path) {
                Storage::disk('public')->delete($letter->file_path);
            }

            $file = $request->file('file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('letters', $filename, 'public');
            
            $data['file_path'] = $path;
            $data['file_name'] = $file->getClientOriginalName();
            $data['file_size'] = $file->getSize();
        }

        $letter->update($data);

        return redirect()->route('letters.index')
            ->with('success', 'Surat berhasil diupdate.');
    }

    public function destroy(Letter $letter)
    {
        // Delete file if exists
        if ($letter->file_path) {
            Storage::disk('public')->delete($letter->file_path);
        }

        $letter->delete();

        return redirect()->route('letters.index')
            ->with('success', 'Surat berhasil dihapus.');
    }

    public function download(Letter $letter)
    {
        if (!$letter->file_path || !Storage::disk('public')->exists($letter->file_path)) {
            abort(404, 'File tidak ditemukan.');
        }

        return Storage::disk('public')->download($letter->file_path, $letter->file_name);
    }

    public function exportPdf(Request $request)
    {
        $query = Letter::with(['category', 'creator']);

        // Apply same filters as index
        if ($request->filled('search')) {
            $query->search($request->search);
        }
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        $letters = $query->get();

        $pdf = PDF::loadView('letters.pdf', compact('letters'));
        return $pdf->download('arsip-surat-' . date('Y-m-d') . '.pdf');
    }

    public function exportExcel(Request $request)
    {
        return Excel::download(new LettersExport($request), 'arsip-surat-' . date('Y-m-d') . '.xlsx');
    }
}