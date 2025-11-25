@extends('templates.app')
@section('content')
<div class="container card p-4 my-5">
    <div class="card-body">
        <h5 class="text-center">PEMBAYARAN TIKET</h5>
        <img src="{{ asset('storage/' . $ticket['ticketPayment'] ['qrcode']) }}"
        alt="" class="d-block mx-auto">
        <div class="w-25 d-block mx-auto mb-4">
            <table class="w-100">
                <tr>
                    <td> {{$ticket ['quantity'] }}2 Tiket</td>
                    <td><b>{{ implode(',', $ticket['rows_of_seats']) }}</b></td>
                </tr>
                <tr>
                    <td>Kursi Reguler</td>
                    <td><b>Rp. {{ number_format($ticket['schedule']['price'], 0, ',', '.')}}
                         <span class="text-secondary">x{{$ticket
                            ['quantity']}}</span></b></td>
                </tr>
                <tr>
                    <td>Biaya Layanan</td>
                    <td><b>Rp. 4.000 <span class="text-secondary">x{{$ticket
                        ['quantity']}}</span></b></td>
                </tr>
                <tr>
                    <td> Promo</td>
                    @php
                    if ($ticket['promo']){
                        $promo = $ticket['promo'] ['type'] == 'percent' ?
                        $ticket ['promo'] ['discount'] . '%' : 'Rp. ' .
                         number_format($ticket ['promo'] ['discount'],0,',','.');
                    } else {
                        $promo = 'Rp. 0';
                    }
                    @endphp
                    <td><b>{{ $promo }}</b></td>
                </tr>
                <hr>

                </div>
            </table>
            <hr>
             @php
                    $price = $ticket['total_price'] + ($ticket['service_fee'] *
                    $ticket['quantity']);
                @endphp
                <div class="d-flex justify-content-end">
                    <b>Total : Rp. {{ number_format($price,0,',','.')}}</b>

        </div>
    </div>
      <form action="{{route('tickets.payment.update' , $ticket ['id'] )}}" method="POST">
            @csrf
            @method('PATCH')
            <button type="submit" class="btn btn-primary btn-block btn-lg"> Sudah Dibayar
            </button>
        </form>
</div>
@endsection
