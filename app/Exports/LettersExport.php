<?php

namespace App\Exports;

use App\Models\Letter;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Illuminate\Http\Request;

class LettersExport implements FromQuery, WithHeadings, WithMapping
{
    use Exportable;

    protected $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    public function query()
    {
        $query = Letter::with(['category', 'creator']);

        // Apply filters
        if ($this->request->filled('search')) {
            $query->search($this->request->search);
        }
        if ($this->request->filled('type')) {
            $query->where('type', $this->request->type);
        }
        if ($this->request->filled('category')) {
            $query->where('category_id', $this->request->category);
        }
        if ($this->request->filled('priority')) {
            $query->where('priority', $this->request->priority);
        }
        if ($this->request->filled('status')) {
            $query->where('status', $this->request->status);
        }

        return $query->orderBy('created_at', 'desc');
    }

    public function headings(): array
    {
        return [
            'No. Surat',
            'Jenis',
            'Subjek',
            'Pengirim',
            'Penerima',
            'Tanggal Surat',
            'Tanggal Diterima',
            'Kategori',
            'Prioritas',
            'Status',
            'Dibuat Oleh',
            'Tanggal Dibuat'
        ];
    }

    public function map($letter): array
    {
        return [
            $letter->letter_number,
            $letter->type == 'incoming' ? 'Masuk' : 'Keluar',
            $letter->subject,
            $letter->sender,
            $letter->recipient,
            $letter->letter_date->format('d/m/Y'),
            $letter->received_date ? $letter->received_date->format('d/m/Y') : '',
            $letter->category ? $letter->category->name : '',
            ucfirst($letter->priority),
            ucfirst($letter->status),
            $letter->creator ? $letter->creator->name : '',
            $letter->created_at->format('d/m/Y H:i')
        ];
    }
}