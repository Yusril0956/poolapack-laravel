@extends('app')

@section('content')
    <h1>Tambah Siswa</h1>
    <form action="{{ route('siswa.store') }}" method="POST">
        @csrf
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
            <input type="text" class="form-control" name="name" value="{{ old('name') }}" placeholder="nama siswa" aria-label="Nama Siswa"
                aria-describedby="addon-wrapping" required>
        </div>
        <div class="mb-3 input-group flex-nowrap">
            <span class="input-group-text" id="addon-wrapping">Kota</span>
            <select class="form-select" id="kota_id" name="kota_id">
                <option value="">Pilih Kota</option>
                @foreach ($kotas as $kota)
                    <option value="{{ $kota->id }}" {{ old('kota_id') == $kota->id ? 'selected' : '' }}>{{ $kota->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3 input-group flex-nowrap">
            <span class="input-group-text" id="addon-wrapping">Kecamatan</span>
            <select class="form-select" id="kecamatan_id" name="kecamatan_id">
                <option value="">Pilih Kecamatan</option>
            </select>
        </div>
        <div class="mb-3 input-group flex-nowrap">
            <span class="input-group-text" id="addon-wrapping">Alamat</span>
            <input type="text" class="form-control" id="alamat" name="alamat" required>
        </div>
        <a href="{{ route('siswa.index') }}" class="btn btn-secondary">Kembali</a>
        <button type="submit" class="btn btn-primary">Simpan</button>
    </form>
    <script>
        const kecamatanUrl = '{{ url('kecamatans') }}';
        document.getElementById('kota_id').addEventListener('change', function() {
            const kotaId = this.value;
            const kecamatanSelect = document.getElementById('kecamatan_id');

            kecamatanSelect.innerHTML = '<option value="">Loading...</option>';

            if (!kotaId) {
                kecamatanSelect.innerHTML = '<option value="">Pilih Kecamatan</option>';
                return;
            }

            fetch(kecamatanUrl + '/' + kotaId)
                .then(res => res.json())
                .then(data => {
                    kecamatanSelect.innerHTML = '<option value="">Pilih Kecamatan</option>';

                    data.forEach(kecamatan => {
                        kecamatanSelect.innerHTML += `
                    <option value="${kecamatan.id}">${kecamatan.name}</option>
                `;
                    });
                })
                .catch(err => {
                    console.error(err);
                    kecamatanSelect.innerHTML = '<option value="">Pilih Kecamatan</option>';
                });
        });
    </script>
@endsection
