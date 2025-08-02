<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Arsip Surat</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .badge {
            padding: 2px 6px;
            border-radius: 3px;
            color: white;
            font-size: 10px;
        }
        .badge-info { background-color: #17a2b8; }
        .badge-warning { background-color: #ffc107; color: #212529; }
        .badge-success { background-color: #28a745; }
        .badge-primary { background-color: #007bff; }
        .badge-danger { background-color: #dc3545; }
        .badge-secondary { background-color: #6c757d; }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN ARSIP SURAT</h2>
        <p>Tanggal Export: {{ date('d F Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>No. Surat</th>
                <th>Jenis</th>
                <th>Subjek</th>
                <th>Pengirim/Penerima</th>
                <th>Tanggal</th>
                <th>Kategori</th>
                <th>Prioritas</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($letters as $index => $letter)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $letter->letter_number }}</td>
                <td>
                    <span class="badge {{ $letter->type == 'incoming' ? 'badge-info' : 'badge-warning' }}">
                        {{ $letter->type == 'incoming' ? 'Masuk' : 'Keluar' }}
                    </span>
                </td>
                <td>{{ $letter->subject }}</td>
                <td>{{ $letter->type == 'incoming' ? $letter->sender : $letter->recipient }}</td>
                <td>{{ $letter->letter_date->format('d/m/Y') }}</td>
                <td>{{ $letter->category ? $letter->category->name : '-' }}</td>
                <td>
                    <span class="badge {{ 
                        $letter->priority == 'low' ? 'badge-success' : 
                        ($letter->priority == 'normal' ? 'badge-primary' : 
                        ($letter->priority == 'high' ? 'badge-warning' : 'badge-danger')) 
                    }}">
                        {{ ucfirst($letter->priority) }}
                    </span>
                </td>
                <td>
                    <span class="badge {{ 
                        $letter->status == 'draft' ? 'badge-secondary' : 
                        ($letter->status == 'sent' ? 'badge-info' : 
                        ($letter->status == 'received' ? 'badge-success' : 'badge-secondary')) 
                    }}">
                        {{ ucfirst($letter->status) }}
                    </span>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="9" style="text-align: center;">Tidak ada data</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top: 30px; font-size: 10px;">
        <p><strong>Total Surat:</strong> {{ $letters->count() }}</p>
        <p><strong>Dicetak pada:</strong> {{ date('d F Y H:i:s') }}</p>
    </div>
</body>
</html>