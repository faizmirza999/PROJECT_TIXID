@extends('templates.app')
@section('content')
    <div class="container my-5">
        <div class="d-flex justify-content-end">
            <a href="{{route('admin.movies.index')}}" class="btn btn-success">Kembali</a>
        </div>
        @if (Session::get('success'))
            <div class="alert alert-success">{{Session::get('success')}}</div>
        @endif
        <h5 class="mb-3">Data Film</h5>
        <table class="table table-bordered">
            <tr class="text-center">
                <th>#</th>
                <th>Poster</th>
                <th>Judul Film</th>
                <th>Aksi</th>
            </tr>
            @foreach ($movieTrash as $key => $item)
                <tr class="text-center">
                    <th>{{ $key + 1 }}</th>
                    <th>
                        <img src="{{asset('storage/' . $item['poster'])}}" width="120" alt="">
                    </th>
                    <th>{{ $item->title }}</th>
                    <th class="d-flex justify-content-center">
                        <form action="{{ route('admin.movies.restore', $item->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-secondary me-2">Kembalikan</button>
                        </form>
                        <form action="{{ route('admin.movies.delete_Permanent', $item->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Hapus Permanen</button>
                        </form>
                    </th>
                </tr>
            @endforeach
        </table>
    </div>
@endsection
