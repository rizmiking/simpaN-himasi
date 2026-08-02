<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Evaluasi - SIMPAN</title>
</head>
<body>
    <h1>Tambah Evaluasi Baru</h1>
    <a href="{{ route('evaluation.index') }}">Kembali</a><br><br>

    <form action="{{ route('evaluation.store') }}" method="POST">
        @csrf
        
        <label>Pilih Kegiatan:</label><br>
        <select name="activity_id" required>
            <option value="">-- Pilih Kegiatan --</option>
            @foreach($activities as $act)
                <option value="{{ $act->id }}">{{ $act->nama_kegiatan }}</option>
            @endforeach
        </select><br><br>

        <label>Kendala yang dihadapi:</label><br>
        <textarea name="kendala" rows="4" cols="50" required></textarea><br><br>

        <label>Solusi yang dilakukan:</label><br>
        <textarea name="solusi" rows="4" cols="50" required></textarea><br><br>

        <label>Hasil Evaluasi:</label><br>
        <textarea name="evaluasi" rows="4" cols="50" required></textarea><br><br>

        <label>Saran (Opsional):</label><br>
        <textarea name="saran" rows="3" cols="50"></textarea><br><br>

        <button type="submit">Simpan Evaluasi</button>
    </form>
</body>
</html>