<div class="row">

    <div class="col-md-6 mb-3">

        <label>Nama Kegiatan</label>

        <input type="text" name="nama_kegiatan" class="form-control"
            value="{{ old('nama_kegiatan', $activity->nama_kegiatan ?? '') }}">

    </div>

    <div class="col-md-6 mb-3">

        <label>Tema</label>

        <input type="text" name="tema" class="form-control" value="{{ old('tema', $activity->tema ?? '') }}">

    </div>

    <div class="col-md-6 mb-3">

        <label>Jenis</label>

        <input type="text" name="jenis_kegiatan" class="form-control"
            value="{{ old('jenis_kegiatan', $activity->jenis_kegiatan ?? '') }}">

    </div>

    <div class="col-md-6 mb-3">

        <label>Lokasi</label>

        <input type="text" name="lokasi" class="form-control" value="{{ old('lokasi', $activity->lokasi ?? '') }}">

    </div>

    <div class="col-md-6 mb-3">

        <label>Tanggal Mulai</label>

        <input type="date" name="tanggal_mulai" class="form-control"
            value="{{ old('tanggal_mulai', $activity->tanggal_mulai ?? '') }}">

    </div>

    <div class="col-md-6 mb-3">

        <label>Tanggal Selesai</label>

        <input type="date" name="tanggal_selesai" class="form-control"
            value="{{ old('tanggal_selesai', $activity->tanggal_selesai ?? '') }}">

    </div>

    <div class="col-12 mb-3">

        <label>Status</label>

        <select name="status" class="form-select">

            @foreach(['Perencanaan', 'Persiapan', 'Pelaksanaan', 'Evaluasi', 'Selesai'] as $status)

                <option value="{{ $status }}" @selected(old('status', $activity->status ?? '') == $status)>

                    {{ $status }}

                </option>

            @endforeach

        </select>

    </div>

    <div class="col-12 mb-4">

        <label>Deskripsi</label>

        <textarea name="deskripsi" rows="5"
            class="form-control">{{ old('deskripsi', $activity->deskripsi ?? '') }}</textarea>

    </div>

    <div class="col-12">

        <button class="btn btn-primary">

            Simpan

        </button>

        <a href="{{ route('activity.index') }}" class="btn btn-secondary">

            Kembali

        </a>

    </div>

</div>