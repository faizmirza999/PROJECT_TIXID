@extends('templates.app')

@section('content')
    <div class="container my-5 p-4" style="margin-bottom: 20% !important">
        <div class="card-body">
            <b>{{ $schedule['cinema']['name'] }}</b>
            <br><b> {{ now()->format('d,F Y') }} - {{ $hour }}</b>
            <div class="alert alert-secondary">
                <i class="fa-solid fa-into text-danger"></i>Anak Berusia 2 Tahun Wajib Membeli TIket.
            </div>
            <div class="w-50 d-block mx-auto my4">
                <div class="row">
                    <div class="col-4 d-flex">
                        <div style="width: 20px; height: 20px; background:blue;margin-right:5px"></div>Kursi Dipilih
                    </div>
                    <div class="col-4 d-flex">
                        <div style="width: 20px; height: 20px; background:#112646;margin-right:5px"></div>Kursi Tersedia
                    </div>
                    <div class="col-4 d-flex">
                        <div style="width: 20px; height: 20px; background: #eaeaea; margin-right: 5px"></div>Kursi Terjual
                    </div>
                </div>
            </div>
            @php
                $rows = range('A', 'H');
                $cols = range(1, 18);
            @endphp
            @foreach ($rows as $row)
                <div class ="d-flex justify-content-center align-items-center">
                    @foreach ($cols as $col)
                        @if ($col == 7)
                            <div style="width:50px"></div>
                        @elseif ($col == 13)
                            <div style="width:50px"></div>
                        @endif
                        @php
                            $seat = $row . "-" . $col;

                        @endphp
                        @if (in_array($seat, $soldSeatsFormat))
                            <div style="width: 45px; height: 45px; text-align: center; font-weight: bold; color:
                    black; padding-top: 10px; background: #eaeaea; margin:5px;
                    border-radius: 8px;">{{ $row }}{{ $col }}</div>
                        @else
                        <div style="width: 45px; height: 45px; text-align: center; font-weight: bold; color:
                    white; padding-top: 10px; cursor: pointer; background: #112646; margin:5px;
                    border-radius: 8px;"
                            onclick="selectSeat('{{ $schedule->price }}', '{{ $row }}', '{{ $col }}', this)">
                            {{ $row }}{{ $col }}</div>
                            @endif
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>


    <div class="fixed-bottom">
        <div class="p-4 bg-light text-center w-100"><b>LAYAR BIOSKOP</b></div>
        <div class="row w-100 bg-light">
            <div class="col-6 py-3 text-center" style="border: 1px solid grey">
                <h5>Total Harga</h5>
                <h5 id="totalPrice">Rp. -</h5>
            </div>
            <div class="col-6 py-3 text-center" style="border: 1px solid grey">
                <h5>Kursi Dipilih</h5>
                <h5 id="seats"> -</h5>
            </div>
        </div>
        <input type="hidden" id="user_id" value="{{ Auth::user()->id }}">
        <input type="hidden" id="schedule_id" value="{{ $schedule->id }}">
        <input type="hidden" id="date" value="{{ now() }}">
        <input type="hidden" id="hour" value="{{ $hour }}">
        <div class="w-100 bg-light p-2 text-center" id="btnOrder"><b>RINGKASAN ORDER</b></div>
    </div>
@endsection

@push('script')
    <script>
        let seats = [];
        let totalPrice = 0

        function selectSeat(price, row, col, element) {
            let seat = row + "-" + col;
            let indexSeat = seats.indexOf(seat);
            if (indexSeat == -1) {
                seats.push(seat);
                element.style.background = 'blue';
            } else {
                seats.splice(indexSeat, 1);
                element.style.background = '#112646';
            }

            totalPrice = price * seats.length;
            let totalPriceElement = document.querySelector("#totalPrice");
            totalPriceElement.innerText = totalPrice;

            let seatsElement = document.querySelector("#seats");
            seatsElement.innerText = seats.join(',')


            let btnOrder = document.querySelector("#btnOrder");
            if (seats.length > 0) {
                btnOrder.classList.remove('bg-light');
                btnOrder.style.background = '#112646';
                btnOrder.style.color = 'white';
                btnOrder.style.cursor = 'pointer';
                btnOrder.onclick = createTicket;
            } else {
                btnOrder.classList.add('bg-light');
                btnOrder.style.background = '';
                btnOrder.style.color = '  ';
                btnOrder.style.cursor = '';
                btnOrder.onclick = null;
            }
        }

        function createTicket() {
            $.ajax({
                url: "{{ route('tickets.store') }}",
                method: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    user_id: $("#user_id").val(),
                    schedule_id: $("#schedule_id").val(),
                    date: $("#date").val(),
                    hour: $("#hour").val(),
                    rows_of_seats: seats,
                    quantity: seats.length,
                    total_price: totalPrice,
                    service_fee: 4000 * seats.length
                },
                success: function(response) {
                    let ticketId = response.data.id;
                    window.location.href = `/tickets/${ticketId}/order`;
                },
                error: function(message) {
                    alert('Gagal membuat data tiket!');
                }
            });
        }
    </script>
@endpush
