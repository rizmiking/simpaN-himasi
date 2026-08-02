<div class="row">

    <div class="col-md-6 mb-3">

        <label class="form-label">

            Kegiatan

        </label>

        <select name="activity_id" class="form-select">

            <option value="">Pilih Kegiatan</option>

            @foreach($activities as $activity)

                <option value="{{ $activity->id }}" @selected(old('activity_id') == $activity->id)>

                    {{ $activity->nama_kegiatan }}

                </option>

            @endforeach

        </select>

        @error('activity_id')

            <small class="text-danger">

                {{ $message }}

            </small>

        @enderror

    </div>

    <div class="col-md-6 mb-3">

        <label class="form-label">

            Kategori

        </label>

        <select name="kategori" class="form-select">

            @foreach(['Proposal', 'TOR', 'RAB', 'Rundown', 'Surat', 'LPJ'] as $kategori)

                <option value="{{ $kategori }}" @selected(old('kategori') == $kategori)>

                    {{ $kategori }}

                </option>

            @endforeach

        </select>

        @error('kategori')

            <small class="text-danger">

                {{ $message }}

            </small>

        @enderror

    </div>

    <div class="col-12 mb-4">

        <label class="form-label">

            Upload File

        </label>

        <input type="file" name="file_dokumen" class="form-control">

        <small class="text-muted">

            Format:
            PDF,
            DOC,
            DOCX,
            XLS,
            XLSX
            (Maks. 5 MB)

        </small>

        @error('file_dokumen')

            <br>

            <small class="text-danger">

                {{ $message }}

            </small>

        @enderror

    </div>

    <div class="col-12">

        <button class="btn btn-primary">

            <i class="bi bi-cloud-upload"></i>

            Upload

        </button>

        <a href="{{ route('document.index') }}" class="btn btn-secondary">

            <i class="bi bi-arrow-left"></i>

            Kembali

        </a>

    </div>

</div>