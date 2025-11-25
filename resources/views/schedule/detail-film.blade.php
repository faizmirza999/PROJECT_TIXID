@extends('templates.app')

@section('content')
    <div class="container pt-5">
        <div class="w-75 d-block m-auto">
            <div class="d-flex">
                <div style="width: 150px; height: 200px;">
                    <img src="{{ asset('storage/' . $movie['poster']) }}" alt="" class="w-100">
                </div>
                <div class="ms-5 mt-4">
                    <h5>{{ $movie['title'] }}</h5>
                    <table>
                        <tr>
                            <td><b class="text-secodary">Genre</b></td>
                            <td class="px-3">:</td>
                            <td>{{ $movie['genre'] }}</td>
                        </tr>
                        <tr>
                            <td><b class="text-secodary">Durasi</b></td>
                            <td class="px-3">:</td>
                            <td>{{ $movie['duration'] }}</td>
                        </tr>
                        <tr>
                            <td><b class="text-secodary">Sutradara</b></td>
                            <td class="px-3">:</td>
                            <td>{{ $movie['director'] }}</td>
                        </tr>
                        <tr>
                            <td><b class="text-secodary">Rating Usia</b></td>
                            <td class="px-3">:</td>
                            <td>{{ $movie['age_rating'] }}+</td>
                        </tr>
                    </table>
                </div>
            </div>
            <div class="w-100 row mt-5">
                <div class="col-6 pe-5">
                    <div class="d-flex flex-column justify-content-end align-items-end">
                        <div class="d-flex align-items-center">
                            <h3 class="text-warning me-2">9.2</h3>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                            <i class="fas fa-star text-warning"></i>
                        </div>
                        <small>4.414 Vote</small>
                    </div>
                </div>
                <div class="col-6 ps-5" style="border-left: 2px solid #c7c7c7">
                    <div class="d-flex align-items-center">
                        <div class="fas fa-heart text-danger me-2"></div>
                        <b>Masukan Watchlist</b>
                    </div>
                    <small>9.000 Orang</small>
                </div>
            </div>
            <div class="d-flex w-100 bg-light mt-3">
                <div class="dropdown">
                    <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown"
                        aria-expanded="false">Bioskop</button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#">Bogor</a></li>
                        <li><a class="dropdown-item" href="#">Jakarta Timur</a></li>
                        <li><a class="dropdown-item" href="#">Jakarta Barat</a></li>
                    </ul>
                </div>
                @php
                    if (request()->get('sortirHarga') == 'ASC') {
                        // kalau di url ?sortirHarga dan nilai nya DESC ganti jadi ASC
                        $sortirHarga = 'DESC';
                    } elseif (request()->get('sortirHarga') == 'DESC') {
                        $sortirHarga = 'ASC';
                    } else {
                        // kalau baru pertama kali sort,pake
                        $sortirHarga = 'ASC';
                    }
                    if (request()->get('sortirAlfabet') == 'ASC') {
                        // kalau di url ?sortirHarga dan nilai nya DESC ganti jadi ASC
                        $sortirAlfabet = 'DESC';
                    } elseif (request()->get('sortirAlfabet') == 'DESC') {
                        $sortirAlfabet = 'ASC';
                    } else {
                        // kalau baru pertama kali sort,pake
                        $sortirAlfabet = 'ASC';
                    }

                @endphp
                <div class="dropdown">
                    <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown"
                        aria-expanded="false">Sortir</button>
                    <ul class="dropdown-menu" aria-lebelledby="dropdownMenuButton1">
                        <li><a class="dropdown-item" href="?sortirHarga={{ $sortirHarga }}">Harga</a></li>
                        <li><a class="dropdown-item" href="?sortirAlfabet">Alfabet</a></li>
                    </ul>
                </div>
            </div>
            <div class="mb-5">
                @foreach ($movie['schedules'] as $schedule)
                    <div class="w-100 my-3">
                        <div class="d-flex justify-content-between">
                            {{-- kiri --}}
                            <div>
                                <i class="fas fa-solid fa-building"></i><b
                                    class="ms-2">{{ $schedule['cinema']['name'] }}</b>
                                <br>
                                <small class="ms-3">{{ $schedule['cinema']['location'] }}</small>
                            </div>
                            {{-- kanann --}}
                            <div>
                                <b>Rp. {{ number_format($schedule['price'], 0, ',', '.') }}</b>
                            </div>
                        </div>


                        <div class ="d-flex gap-3 ps-3 my-2">
                            @foreach ($schedule['hours'] as $index => $hours)
                                <div class="btn btn-outline-secondary"
                                    onclick="selectedHour('{{ $schedule->id }}',
                            '{{ $index }}', this)">
                                    {{ $hours }}</div>
                            @endforeach

                        </div>
                    </div>
                @endforeach
                <div class="w-100 p-2 text-center fixed-bottom" id="wrapper-btn">
                    <a href="" id="btn-ticket"> <i class="fa-solid fa-ticket"> </i>Beli Tiket</a>
                </div>
            </div>
        </div>
    @endsection

    @push('script')
        <script>

            let selectedHours = null;
            let selectedSchedule = null;
            let lastClickedElement = null;

            function selectedHour(scheduleId, hourId, el) {

                selectedHours = hourId;
                selectedSchedule = scheduleId;

                if (lastClickedElement) {
                    lastClickedElement.style.background = "";
                    lastClickedElement.style.color = "";
                    lastClickedElement.style.borderColor = "";
                }

                el.style.background = "#112646";
                el.style.color = "white";
                el.style.borderColor = "#112646";

                lastClickedElement = el;


                let btnWrapper = document.querySelector("#wrapper-btn");
                let btnTicket = document.querySelector("#btn-ticket");

                btnWrapper.style.background = "#112646";
                btnTicket.style.color = "white";
                btnWrapper.style.borderColor = "#112646";


                let url = "{{route('schedules.show_seats',['scheduleId' => ':schedule', 'hourId'=> ':hour']) }}"
                .replace(':schedule', scheduleId)
                .replace(':hour',hourId);
                // replace ->mengganti:schedule dan :hour menjadi data yg sebenarnya
                // isi href pada e beli tiket
                btnTicket.href = url;
            }
        </script>
    @endpush
