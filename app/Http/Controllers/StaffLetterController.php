<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\Letter;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class StaffLetterController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
        $this->middleware('role:admin,staff');
    }

    /**
     * Display a listing of letters for staff
     */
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

        $letters = $query->paginate(15)->withQueryString();
        $categories = Category::all();

        // Statistics
        $stats = [
            'total' => Letter::count(),
            'incoming' => Letter::where('type', 'incoming')->count(),
            'outgoing' => Letter::where('type', 'outgoing')->count(),
            'pending' => Letter::whereIn('status', ['draft', 'sent'])->count(),
            'high_priority' => Letter::whereIn('priority', ['high', 'urgent'])->count(),
        ];

        return view('staff.letters.index', compact('letters', 'categories', 'stats'));
    }

    /**
     * Show the form for creating a new letter
     */
    public function create()
    {
        $categories = Category::all();
        return view('staff.letters.create', compact('categories'));
    }

    /**
     * Store a newly created letter
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'letter_number' => 'required|unique:letters|max:50',
            'type' => 'required|in:incoming,outgoing',
            'subject' => 'required|max:255',
            'sender' => 'nullable|max:255',
            'recipient' => 'nullable|max:255',
            'letter_date' => 'required|date',
            'received_date' => 'nullable|date|after_or_equal:letter_date',
            'category_id' => 'nullable|exists:categories,id',
            'priority' => 'required|in:low,normal,high,urgent',
            'status' => 'required|in:draft,sent,received,archived',
            'content' => 'nullable',
            'notes' => 'nullable',
            'file' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240'
        ], [
            'letter_number.required' => 'Nomor surat wajib diisi.',
            'letter_number.unique' => 'Nomor surat sudah digunakan.',
            'type.required' => 'Jenis surat wajib dipilih.',
            'subject.required' => 'Perihal surat wajib diisi.',
            'letter_date.required' => 'Tanggal surat wajib diisi.',
            'received_date.after_or_equal' => 'Tanggal terima tidak boleh lebih awal dari tanggal surat.',
            'priority.required' => 'Prioritas surat wajib dipilih.',
            'status.required' => 'Status surat wajib dipilih.',
            'file.mimes' => 'File harus berformat PDF, DOC, DOCX, JPG, JPEG, atau PNG.',
            'file.max' => 'Ukuran file maksimal 10MB.'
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
            try {
                $file = $request->file('file');
                $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
                $path = $file->storeAs('letters', $filename, 'public');
                
                $data['file_path'] = $path;
                $data['file_name'] = $file->getClientOriginalName();
                $data['file_size'] = $file->getSize();
            } catch (\Exception $e) {
                return back()->with('error', 'Gagal mengupload file. Silakan coba lagi.')
                           ->withInput();
            }
        }

        try {
            Letter::create($data);
            return redirect()->route('staff.letters.index')
                ->with('success', 'Surat "' . $request->subject . '" berhasil ditambahkan.');
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan saat menyimpan data.')
                        ->withInput();
        }
    }

    /**
     * Display the specified letter
     */
    public function show(Letter $letter)
    {
        $letter->load(['category', 'creator', 'updater']);
        return view('staff.letters.show', compact('letter'));
    }

    /**
     * Show the form for editing the specified letter
     */
    public function edit(Letter $letter)
    {
        $categories = Category::all();
        return view('staff.letters.edit', compact('letter', 'categories'));
    }

    /**
     * Update the specified letter
     */
    public function update(Request $request, Letter $letter)
    {
        $validator = Validator::make($request->all(), [
            'letter_number' => 'required|unique:letters,letter_number,' . $letter->id . '|max:50',
            'type' => 'required|in:incoming,outgoing',
            'subject' => 'required|max:255',
            'sender' => 'nullable|max:255',
            'recipient' => 'nullable|max:255',
            'letter_date' => 'required|date',
            'received_date' => 'nullable|date|after_or_equal:letter_date',
            'category_id' => 'nullable|exists:categories,id',
            'priority' => 'required|in:low,normal,high,urgent',
            'status' => 'required|in:draft,sent,received,archived',
            'content' => 'nullable',
            'notes' => 'nullable',
            'file' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240',
            'remove_file' => 'nullable|boolean'
        ], [
            'letter_number.required' => 'Nomor surat wajib diisi.',
            'letter_number.unique' => 'Nomor surat sudah digunakan.',
            'type.required' => 'Jenis surat wajib dipilih.',
            'subject.required' => 'Perihal surat wajib diisi.',
            'letter_date.required' => 'Tanggal surat wajib diisi.',
            'received_date.after_or_equal' => 'Tanggal terima tidak boleh lebih awal dari tanggal surat.',
            'priority.required' => 'Prioritas surat wajib dipilih.',
            'status.required' => 'Status surat wajib dipilih.',
            'file.mimes' => 'File harus berformat PDF, DOC, DOCX, JPG, JPEG, atau PNG.',
            'file.max' => 'Ukuran file maksimal 10MB.'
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

        // Handle file removal
        if ($request->remove_file == '1') {
            if ($letter->file_path && Storage::disk('public')->exists($letter->file_path)) {
                Storage::disk('public')->delete($letter->file_path);
            }
            $data['file_path'] = null;
            $data['file_name'] = null;
            $data['file_size'] = null;
        }
        // Handle file upload
        elseif ($request->hasFile('file')) {
            try {
                // Delete old file
                if ($letter->file_path && Storage::disk('public')->exists($letter->file_path)) {
                    Storage::disk('public')->delete($letter->file_path);
                }

                $file = $request->file('file');
                $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $file->getClientOriginalName());
                $path = $file->storeAs('letters', $filename, 'public');
                
                $data['file_path'] = $path;
                $data['file_name'] = $file->getClientOriginalName();
                $data['file_size'] = $file->getSize();
            } catch (\Exception $e) {
                return back()->with('error', 'Gagal mengupload file. Silakan coba lagi.')
                           ->withInput();
            }
        }

        try {
            $letter->update($data);
            return redirect()->route('staff.letters.index')
                ->with('success', 'Surat "' . $request->subject . '" berhasil diupdate.');
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan saat mengupdate data.')
                        ->withInput();
        }
    }

    /**
     * Remove the specified letter
     */
    public function destroy(Letter $letter)
    {
        try {
            $subject = $letter->subject;
            
            // Delete file if exists
            if ($letter->file_path && Storage::disk('public')->exists($letter->file_path)) {
                Storage::disk('public')->delete($letter->file_path);
            }

            $letter->delete();

            return redirect()->route('staff.letters.index')
                ->with('success', 'Surat "' . $subject . '" berhasil dihapus.');
        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan saat menghapus data.');
        }
    }

    /**
     * Download letter file
     */
    public function download(Letter $letter)
    {
        if (!$letter->file_path || !Storage::disk('public')->exists($letter->file_path)) {
            return back()->with('error', 'File tidak ditemukan.');
        }

        try {
            return Storage::disk('public')->download($letter->file_path, $letter->file_name);
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal mengunduh file.');
        }
    }

    /**
     * Quick update status
     */
    public function updateStatus(Request $request, Letter $letter)
    {
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:draft,sent,received,archived'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Status tidak valid.'
            ], 400);
        }

        try {
            $letter->update([
                'status' => $request->status,
                'updated_by' => auth()->id()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Status berhasil diupdate.',
                'new_status' => $request->status,
                'badge_class' => $letter->fresh()->status_badge
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengupdate status.'
            ], 500);
        }
    }

    /**
     * Quick update priority
     */
    public function updatePriority(Request $request, Letter $letter)
    {
        $validator = Validator::make($request->all(), [
            'priority' => 'required|in:low,normal,high,urgent'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Prioritas tidak valid.'
            ], 400);
        }

        try {
            $letter->update([
                'priority' => $request->priority,
                'updated_by' => auth()->id()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Prioritas berhasil diupdate.',
                'new_priority' => $request->priority,
                'badge_class' => $letter->fresh()->priority_badge
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengupdate prioritas.'
            ], 500);
        }
    }

    /**
     * Bulk action for letters
     */
    public function bulkAction(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'action' => 'required|in:delete,archive,change_status',
            'letter_ids' => 'required|array|min:1',
            'letter_ids.*' => 'exists:letters,id',
            'status' => 'required_if:action,change_status|in:draft,sent,received,archived'
        ]);

        if ($validator->fails()) {
            return back()->with('error', 'Data tidak valid.');
        }

        try {
            $letterIds = $request->letter_ids;
            $count = 0;

            switch ($request->action) {
                case 'delete':
                    $letters = Letter::whereIn('id', $letterIds)->get();
                    foreach ($letters as $letter) {
                        if ($letter->file_path && Storage::disk('public')->exists($letter->file_path)) {
                            Storage::disk('public')->delete($letter->file_path);
                        }
                        $letter->delete();
                        $count++;
                    }
                    $message = $count . ' surat berhasil dihapus.';
                    break;

                case 'archive':
                    $count = Letter::whereIn('id', $letterIds)->update([
                        'status' => 'archived',
                        'updated_by' => auth()->id()
                    ]);
                    $message = $count . ' surat berhasil diarsipkan.';
                    break;

                case 'change_status':
                    $count = Letter::whereIn('id', $letterIds)->update([
                        'status' => $request->status,
                        'updated_by' => auth()->id()
                    ]);
                    $message = $count . ' surat berhasil diupdate statusnya.';
                    break;
            }

            return redirect()->route('staff.letters.index')
                ->with('success', $message);

        } catch (\Exception $e) {
            return back()->with('error', 'Terjadi kesalahan saat memproses data.');
        }
    }

    /**
     * Get letters by category (AJAX)
     */
    public function getByCategory(Request $request)
    {
        $categoryId = $request->get('category_id');
        
        $letters = Letter::with(['category', 'creator'])
            ->when($categoryId, function ($query, $categoryId) {
                return $query->where('category_id', $categoryId);
            })
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data' => $letters
        ]);
    }
}