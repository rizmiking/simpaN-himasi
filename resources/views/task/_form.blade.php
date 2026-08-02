<div class="row">

    <div class="col-md-6 mb-3">

        <label class="form-label">Kegiatan</label>

        <select name="activity_id" class="form-select">

            <option value="">Pilih Kegiatan</option>

            @foreach($activities as $activity)

                <option value="{{ $activity->id }}" @selected(old('activity_id', $task->activity_id ?? '') == $activity->id)>

                    {{ $activity->nama_kegiatan }}

                </option>

            @endforeach

        </select>

        @error('activity_id')

            <small class="text-danger">{{ $message }}</small>

        @enderror

    </div>

    <div class="col-md-6 mb-3">

        <label class="form-label">Penanggung Jawab</label>

        <select name="committee_id" class="form-select">

            <option value="">Belum Ditentukan</option>

            @foreach($committees as $committee)

                <option value="{{ $committee->id }}" @selected(old('committee_id', $task->committee_id ?? '') == $committee->id)>

                    {{ $committee->nama }}

                </option>

            @endforeach

        </select>

        @error('committee_id')

            <small class="text-danger">{{ $message }}</small>

        @enderror

    </div>

    <div class="col-md-12 mb-3">

        <label class="form-label">Nama Tugas</label>

        <input type="text" name="nama_task" class="form-control" value="{{ old('nama_task', $task->nama_task ?? '') }}">

        @error('nama_task')

            <small class="text-danger">{{ $message }}</small>

        @enderror

    </div>

    <div class="col-md-12 mb-3">

        <label class="form-label">Deskripsi</label>

        <textarea name="deskripsi" rows="5"
            class="form-control">{{ old('deskripsi', $task->deskripsi ?? '') }}</textarea>

        @error('deskripsi')

            <small class="text-danger">{{ $message }}</small>

        @enderror

    </div>

    <div class="col-md-6 mb-3">

        <label class="form-label">Deadline</label>

        <input type="date" name="deadline" class="form-control" value="{{ old('deadline', $task->deadline ?? '') }}">

        @error('deadline')

            <small class="text-danger">{{ $message }}</small>

        @enderror

    </div>

    <div class="col-md-6 mb-3">

        <label class="form-label">Status</label>

        <select name="status" class="form-select">

            @foreach(['To Do', 'Progress', 'Review', 'Done'] as $status)

                <option value="{{ $status }}" @selected(old('status', $task->status ?? '') == $status)>

                    {{ $status }}

                </option>

            @endforeach

        </select>

        @error('status')

            <small class="text-danger">{{ $message }}</small>

        @enderror

    </div>

    <div class="col-12 mt-3">

        <button class="btn btn-primary">

            <i class="bi bi-check-circle"></i>

            Simpan

        </button>

        <a href="{{ route('task.index') }}" class="btn btn-secondary">

            <i class="bi bi-arrow-left"></i>

            Kembali

        </a>

    </div>

</div>