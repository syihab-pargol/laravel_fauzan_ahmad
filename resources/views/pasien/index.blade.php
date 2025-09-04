@extends('layouts.app')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between">
        <h4>Data Pasien</h4>
        {{-- Filter RS --}}
        <select id="filterRS" class="form-select w-25">
            <option value="">-- Semua Rumah Sakit --</option>
            @foreach($rumahSakit as $rs)
                <option value="{{ $rs->id }}">{{ $rs->nama_rumah_sakit }}</option>
            @endforeach
        </select>
    </div>
    <div class="card-body">
        {{-- Form Tambah --}}
        <form action="{{ route('pasien.store') }}" method="POST" class="row g-3 mb-3">
            @csrf
            <div class="col-md-3">
                <input type="text" name="nama_pasien" class="form-control" placeholder="Nama Pasien" required>
            </div>
            <div class="col-md-3">
                <input type="text" name="alamat" class="form-control" placeholder="Alamat" required>
            </div>
            <div class="col-md-2">
                <input type="text" name="no_telpon" class="form-control" placeholder="No Telp" required>
            </div>
            <div class="col-md-2">
                <select name="rumah_sakit_id" class="form-select" required>
                    <option value="">Pilih Rumah Sakit</option>
                    @foreach($rumahSakit as $rs)
                        <option value="{{ $rs->id }}">{{ $rs->nama_rumah_sakit }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary w-100">Tambah</button>
            </div>
        </form>

        {{-- Tabel Pasien --}}
        <div id="pasienTable">
            @include('pasien.table', ['data' => $data])
        </div>
    </div>
</div>

<script>
$('#filterRS').on('change', function() {
    $.ajax({
        url: "/pasien",
        data: { rumah_sakit_id: $(this).val() },
        success: function(res) {
            $('#pasienTable').html($(res).find('#pasienTable').html());
        }
    });
});

$(document).on('click', '.delete', function() {
    let id = $(this).data('id');
    if(confirm("Yakin hapus data?")) {
        $.ajax({
            url: "/pasien/" + id,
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
