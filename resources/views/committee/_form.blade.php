<div class="row">

    <div class="col-md-6 mb-3">

        <label class="form-label">Kegiatan</label>

        <select name="activity_id" class="form-select">

            <option value="">Pilih Kegiatan</option>

            @foreach($activities as $activity)

                <option value="{{ $activity->id }}" @selected(old('activity_id', $committee->activity_id ?? '') == $activity->id)>

                    {{ $activity->nama_kegiatan }}

                </option>

            @endforeach

        </select>

        @error('activity_id')
            <small class="text-danger">{{ $message }}</small>
        @enderror

    </div>

    <div class="col-md-6 mb-3">

        <label class="form-label">Nama Lengkap</label>

        <input type="text" name="nama" class="form-control" value="{{ old('nama', $committee->nama ?? '') }}">

        @error('nama')
            <small class="text-danger">{{ $message }}</small>
        @enderror

    </div>

    <div class="col-md-6 mb-3">

        <label class="form-label">NIM</label>

        <input type="text" name="nim" class="form-control" value="{{ old('nim', $committee->nim ?? '') }}">

        @error('nim')
            <small class="text-danger">{{ $message }}</small>
        @enderror

    </div>

    <div class="col-md-6 mb-3">

        <label class="form-label">Divisi</label>

        <input type="text" name="divisi" class="form-control" value="{{ old('divisi', $committee->divisi ?? '') }}">

        @error('divisi')
            <small class="text-danger">{{ $message }}</small>
        @enderror

    </div>

    <div class="col-md-6 mb-3">

        <label class="form-label">Jabatan</label>

        <input type="text" name="jabatan" class="form-control" value="{{ old('jabatan', $committee->jabatan ?? '') }}">

        @error('jabatan')
            <small class="text-danger">{{ $message }}</small>
        @enderror

    </div>

    <div class="col-md-6 mb-3">

        <label class="form-label">Nomor HP</label>

        <input type="text" name="no_hp" class="form-control" value="{{ old('no_hp', $committee->no_hp ?? '') }}">

        @error('no_hp')
            <small class="text-danger">{{ $message }}</small>
        @enderror

    </div>

    <div class="col-12 mt-3">

        <button class="btn btn-primary">

            <i class="bi bi-check-circle"></i>

            Simpan

        </button>

        <a href="{{ route('committee.index') }}" class="btn btn-secondary">

            <i class="bi bi-arrow-left"></i>

            Kembali

        </a>

    </div>

</div>