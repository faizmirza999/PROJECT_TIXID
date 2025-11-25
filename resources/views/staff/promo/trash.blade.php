@extends('templates.app')

@section('content')
    <div class="container mt-3">
        <div class="d-flex justify-content-end mb-2">
            <a href="{{ route('staff.promos.index') }}" class="btn btn-success">Kembali</a>
        </div>
        <h5>Data Promo</h5>
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        <table class="table table-bordered">
            <tr>
                <th>#</th>
                <th>Kode Promo</th>
                <th>Total Potongan</th>
                <th>Aksi</th>
            </tr>
            @foreach ($promoTrash as $key => $item)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $item->promo_code }}</td>
                    <td>
                        @if ($item->type === 'percent')
                            {{ $item->discount }}%
                        @else
                            Rp. {{ number_format($item->discount, 0, ',', '.') }}
                        @endif
                    </td>
                    <td class="d-flex">
                        <form action="{{ Route('staff.promos.restore', $item->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-secondary me-2">Kembalikan</button>
                        </form>
                        <form action="{{ Route('staff.promos.delete_Permanent', $item->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Hapus Pemanen</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>
    </div>
@endsection
