<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Modul Evaluasi - SIMPAN</title>
</head>
<body>
    <h1>Daftar Evaluasi Kegiatan</h1>
    
    <a href="#">Dashboard</a> | 
    <a href="{{ route('evaluation.create') }}">Tambah Evaluasi Baru</a>

    @if(session('success'))
        <div style="background-color: #d4edda; padding: 10px; margin-top: 15px;">{{ session('success') }}</div>
    @endif

    <table border="1" cellpadding="10" cellspacing="0" style="margin-top: 20px; width: 100%;">
        <thead>
            <tr>
                <th>No</th>
                <th>Kegiatan</th>
                <th>Kendala</th>
                <th>Solusi</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($evaluations as $index => $eval)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $eval->activity->nama_kegiatan ?? '-' }}</td>
                    <td>{{ Str::limit($eval->kendala, 50) }}</td>
                    <td>{{ Str::limit($eval->solusi, 50) }}</td>
                    <td>
                        <a href="{{ route('evaluation.edit', $eval) }}">Edit</a> |
                        <form action="{{ route('evaluation.destroy', $eval) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Hapus evaluasi ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" style="text-align: center;">Belum ada data evaluasi.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>