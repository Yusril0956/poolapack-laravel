@extends('app')

@section('content')
    <h1>Edit Siswa</h1>
    <form action="{{ route('siswa.update', $siswa->id) }}" method="POST">
        @csrf
        @method('PUT')

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="mb-3 input-group flex-nowrap">
            <span class="input-group-text" id="addon-wrapping">Nama</span>
            <input type="text" class="form-control" name="name" value="{{ old('name', $siswa->name) }}" placeholder="nama siswa" aria-label="Nama Siswa"
                aria-describedby="addon-wrapping" required>
        </div>

        <div class="mb-3 input-group flex-nowrap">
            <span class="input-group-text" id="addon-wrapping">Kota</span>
            <select class="form-select" id="kota_id" name="kota_id">
                <option value="">Pilih Kota</option>
                @foreach ($kotas as $kota)
                    <option value="{{ $kota->id }}" {{ (int) old('kota_id', $siswa->kota_id) === (int) $kota->id ? 'selected' : '' }}>{{ $kota->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3 input-group flex-nowrap">
            <span class="input-group-text" id="addon-wrapping">Kecamatan</span>
            <select class="form-select" id="kecamatan_id" name="kecamatan_id">
                <option value="">Pilih Kecamatan</option>
                @foreach ($kecamatans as $kecamatan)
                    <option value="{{ $kecamatan->id }}" {{ (int) old('kecamatan_id', $siswa->kecamatan_id) === (int) $kecamatan->id ? 'selected' : '' }}>{{ $kecamatan->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3 input-group flex-nowrap">
            <span class="input-group-text" id="addon-wrapping">Alamat</span>
            <input type="text" class="form-control" id="alamat" name="alamat" value="{{ old('alamat', $siswa->alamat) }}" required>
        </div>

        <a href="{{ route('siswa.index') }}" class="btn btn-secondary">Kembali</a>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>

    <script>
        const kecamatanUrl = "{{ url('kecamatans') }}";

        function loadKecamatansFor(kotaId, selectedKecamatanId) {
            const kecSelect = document.getElementById('kecamatan_id');
            kecSelect.innerHTML = '<option value="">Loading...</option>';
            if (!kotaId) {
                kecSelect.innerHTML = '<option value="">Pilih Kecamatan</option>';
                return;
            }
            fetch(kecamatanUrl + '/' + kotaId)
                .then(res => res.json())
                .then(data => {
                    kecSelect.innerHTML = '<option value="">Pilih Kecamatan</option>';
                    data.forEach(k => {
                        const selected = selectedKecamatanId && selectedKecamatanId == k.id ? 'selected' : '';
                        const opt = document.createElement('option');
                        opt.value = k.id;
                        opt.innerText = k.name;
                        if (selected) opt.selected = true;
                        kecSelect.appendChild(opt);
                    });
                })
                .catch(err => {
                    console.error(err);
                    kecSelect.innerHTML = '<option value="">Pilih Kecamatan</option>';
                });
        }

        document.getElementById('kota_id').addEventListener('change', function() {
            loadKecamatansFor(this.value, null);
        });

        document.addEventListener('DOMContentLoaded', function() {
            const currentKota = @json(old('kota_id', $siswa->kota_id));
            const currentKecamatan = @json(old('kecamatan_id', $siswa->kecamatan_id));
            if (currentKota) {
                loadKecamatansFor(currentKota, currentKecamatan);
            }
        });
    </script>

@endsection
