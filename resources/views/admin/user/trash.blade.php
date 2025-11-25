@extends('templates.app')

@section('content')
    <div class="container mt-3">
        <div class="d-flex justify-content-end">
            <a href="{{ route('admin.users.index') }}" class="btn btn-success">Kembali</a>
        </div>
        <h5 class="mt-3">Data Pengguna & Staff</h5>
        @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success') }}</div>
        @endif
        <table class="table table-bordered">
            <tr>
                <th>#</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Role</th>
                <th>Aksi</th>
            </tr>
            @foreach ($userTrash as $key => $item)
                <tr>
                    <td>{{ $key+1 }}</td>
                    <td>{{ $item['name'] }}</td>
                    <td>{{ $item['email'] }}</td>
                    <td>
                        @if ($item['role'] === 'admin')
                            <span class="badge bg-success">Admin</span>
                        @elseif ($item['role'] === 'staff')
                            <span class="badge bg-primary">Staff</span>
                        @endif
                    </td>

                    <td class="d-flex">
                        <form action="{{ route('admin.users.restore', $item->id) }}" method="POST">
                            @csrf
                            @method ('PATCH')
                            <button type="submit" class=" btn btn-secondary me-3">Kembalikan</button>
                        </form>
                        <form action="{{ route('admin.users.delete_Permanent', $item->id) }}" method="POST">
                            @csrf
                            @method ('DELETE')
                            <button type="submit" class=" btn btn-danger">Hapus Permanen</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>
    </div>
@endsection
