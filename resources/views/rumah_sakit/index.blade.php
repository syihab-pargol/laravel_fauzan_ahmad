@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header">
        <h4>Data Rumah Sakit</h4>
    </div>
    <div class="card-body">
        {{-- Form Tambah --}}
        <form action="{{ route('rumahsakit.store') }}" method="POST" class="row g-3 mb-3">
            @csrf
            <div class="col-md-3">
                <input type="text" name="nama_rumah_sakit" class="form-control" placeholder="Nama Rumah Sakit" required>
            </div>
            <div class="col-md-3">
                <input type="text" name="alamat" class="form-control" placeholder="Alamat" required>
            </div>
            <div class="col-md-2">
                <input type="email" name="email" class="form-control" placeholder="Email" required>
            </div>
            <div class="col-md-2">
                <input type="text" name="telepon" class="form-control" placeholder="Telepon" required>
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary w-100">Tambah</button>
            </div>
        </form>

        {{-- Tabel --}}
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th><th>Nama</th><th>Alamat</th><th>Email</th><th>Telepon</th><th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($data as $rs)
                <tr>
                    <td>{{ $rs->id }}</td>
                    <td>{{ $rs->nama_rumah_sakit }}</td>
                    <td>{{ $rs->alamat }}</td>
                    <td>{{ $rs->email }}</td>
                    <td>{{ $rs->telepon }}</td>
                    <td>
                        <button class="btn btn-danger btn-sm delete" data-id="{{ $rs->id }}">Hapus</button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<script>
$(document).on('click', '.delete', function() {
    let id = $(this).data('id');
    if(confirm("Yakin hapus data?")) {
        $.ajax({
            url: "/rumahsakit/" + id,
            type: "DELETE",
            data: { "_token": "{{ csrf_token() }}" },
            success: function(resp) {
                location.reload();
            }
        });
    }
});
</script>
@endsection
