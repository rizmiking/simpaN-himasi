<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Evaluasi - SIMPAN</title>
</head>
<body>
    <h1>Edit Evaluasi</h1>
    <a href="{{ route('evaluation.index') }}">Kembali</a><br><br>

    <form action="{{ route('evaluation.update', $evaluation) }}" method="POST">
        @csrf
        @method('PUT')
        
        <label>Pilih Kegiatan:</label><br>
        <select name="activity_id" required>
            @foreach($activities as $act)
                <option value="{{ $act->id }}" {{ $evaluation->activity_id == $act->id ? 'selected' : '' }}>
                    {{ $act->nama_kegiatan }}
                </option>
            @endforeach
        </select><br><br>

        <label>Kendala yang dihadapi:</label><br>
        <textarea name="kendala" rows="4" cols="50" required>{{ $evaluation->kendala }}</textarea><br><br>

        <label>Solusi yang dilakukan:</label><br>
        <textarea name="solusi" rows="4" cols="50" required>{{ $evaluation->solusi }}</textarea><br><br>

        <label>Hasil Evaluasi:</label><br>
        <textarea name="evaluasi" rows="4" cols="50" required>{{ $evaluation->evaluasi }}</textarea><br><br>

        <label>Saran (Opsional):</label><br>
        <textarea name="saran" rows="3" cols="50">{{ $evaluation->saran }}</textarea><br><br>

        <button type="submit">Update Evaluasi</button>
    </form>
</body>
</html>