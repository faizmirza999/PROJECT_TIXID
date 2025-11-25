@extends('templates.app')

@section('content')
<div class="container my-3">
    <div class="d-flex justify-content-end mb-2">
       <a href="{{ route('staff.schedules.index') }}" class="btn btn-secondary">Kembali</a>
    </div>

    <h3 class="my-3">Data Jadwal Tayangan</h3>
    @if (Session::get('success'))
        <div class="alert alert-success">
            {{ Session::get('success') }}
        </div>
    @endif
    <table class="table table-bordered">
        <tr>
            <th>#</th>
            <th>Nama Bioskop</th>
            <th>Judul Film</th>
            <th>Aksi</th>
        </tr>

        @foreach ($scheduleTrash as $key => $schedule)
            <tr>
                <td>{{ $key + 1 }}</td>
                <td>{{ $schedule['cinema']['name'] }}</td>
                <td>{{ $schedule['movie']['title'] }}</td>

                <td class="d-flex">
                    <form action="{{ route('staff.schedules.restore', $schedule->id)}}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-success ms-2"
                            onclick="return confirm('Yakin ingin menghapus data ini?')">
                           Kembalikan
                        </button>
                    </form>
                     <form action="{{ route('staff.schedules.delete_Permanent', $schedule->id)}}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger ms-2"
                            onclick="return confirm('Yakin ingin menghapus data ini?')">
                            Permanen Hapus
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
</div>
@endsection

{{-- Modal Tambah Data --}}
