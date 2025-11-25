<?php

namespace App\Http\Controllers;

use App\Models\Cinema;
use App\Models\Movie;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ScheduleExport;
use Yajra\DataTables\Facades\DataTables;

class ScheduleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cinemas = Cinema::all();
        $movies = Movie::all();

        $schedules = Schedule::with(['cinema', 'movie'])->get();

        return view('staff.schedule.index', compact('cinemas','movies','schedules'));
    }
   public function datatables()
    {
        // jika data yang diambil tidak ada relasi gunakan query() untuk menyiapkan, jika ada relasi gunakan wirh([]) : Movie::with(['schedules])
        // query() : menyiapkan query eloquent model untuk dipake di datatables
        $schedule = Schedule::with(['cinema', 'movie'])->get();
        // of() : mengambil query eloquent dari model yang akan diproses datanya
        return DataTables::of($schedule)
            // memunculkan angka 1=dst di table
            ->addIndexColumn()
            // addColumn('', function) : membuat column, menyajikan data selain data asli dari db
            ->addColumn('cinema', function ($schedule) {
                return $schedule->cinema->name;
            })
            ->addColumn('movie', function ($schedule) {
                return $schedule->movie->title;
            })
            ->addColumn('price', function ($schedule) {
                return 'Rp ' . number_format($schedule->price, 0, ',', '.');
            })
            ->addColumn('hours', function ($schedule) {
                $hours = $schedule->hours ?? [];
                $list = '<ul class="list-unstyled">';
                foreach ($hours as $hour) {
                    $list .= '<li>' . $hour . '</li>';
                }
                $list .= '</ul>';
                return $list;
            })
            ->addColumn('btnActions', function ($schedule) {
                $btnEdit = '<a href="' . route('staff.schedules.edit', $schedule['id']) . '" class="btn btn-secondary">Edit</a>';
                $btnDelete = '<form action="' . route('staff.schedules.delete', $schedule->id) . '" method="POST">' .
                    csrf_field() .
                    method_field('DELETE') . '
                            <button type="submit" class="btn btn-danger">Hapus</button>
                        </form>';

                return '<div class="d-flex gap-2">' . $btnEdit . $btnDelete . '</div>';
            })

            // daftarkan nama dari addColumn untuk dipanggil di JS datatables nya
            ->rawColumns(['hours', 'btnActions'])
            // ubah query jadi json agar bisa di baca JS datatables
            ->make(true);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'cinema_id' => 'required',
            'movie_id' => 'required',
            'price' => 'required|numeric',
            //karna hours array,yg validasi isi array nya (tanda.) dan di validasinya semua isi item aarray (tanda*)
            'hours.*' => 'required|date_format:H:i',
        ], [
            'cinema_id.required' => 'Bioskop wajib diisi',
            'movie_id.required' => 'Film wajib diisi',
            'price.required' => 'Harga wajib diisi',
            'price.numeric' => 'Harga wajib berupa angka',
            'hours.*.required' => 'Jam Tayang wajib diisi',
            'hours.*.date_format' => 'Format Jam Tayang tidak valid',
        ]);

        //pengecekan apakah ada bisokop dan film yg di pilih skrng di db nya.kalau ada ambil jamnya
        $hours = Schedule::where('cinema_id', $request->cinema_id)->where('movie_id', $request->movie_id)->value('hours');
        $hoursBefore = $hours ? $hours : [];
        $mergedHours = array_merge($hoursBefore, $request->hours);
        $newHours = array_unique($mergedHours);
        $createData = Schedule::updateOrCreate([
            'cinema_id' => $request->cinema_id,
            'movie_id' => $request->movie_id,
            'price' => $request->price,
            'hours' => $newHours,
        ]);
        if ($createData) {
            return redirect()->route('staff.schedules.index')->with('success', 'Berhasil menambahkan data.');
        } else {
            return redirect()->route('staff.schedules.index')->with('error', 'Gagal menambahkan data.');
        }

        $schedule = new Schedule();
        $schedule->cinema_id = $request->cinema_id;
        $schedule->movie_id = $request->movie_id;
        $schedule->hours = $request->hours; // Menyimpan array jam tayang
        $schedule->price = $request->price;
        $schedule->save();

        return redirect()->route('staff.schedules.index')->with('success', 'Jadwal berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Schedule $schedule)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Schedule $schedule, $id)
    {
        $schedule = schedule::where('id', $id)->with(['cinema', 'movie'])->first();
        return view('staff.schedule.edit', compact('schedule'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Schedule $schedule, $id)
    {
        $request->validate([
            'price' => 'required|numeric',
            'hours.*' => 'required|date_format:H:i',
        ], [
            'price.required' => 'Harga wajib diisi',
            'price.numeric' => 'Harga wajib berupa angka',
            'hours.*.required' => 'Jam Tayang wajib diisi',
            'hours.*.date_format' => 'Jam tayang harus diisi dengan format jam:menit',
        ]);

        $updateData = Schedule::where('id', $id)->update([
            'price' => $request->price,
            'hours' => $request->hours,
        ]);

        if ($updateData) {
            return redirect()->route('staff.schedules.index')->with('success', 'Berhasil mengubah data.');
        } else {
            return redirect()->back('staff.schedules.index')->with('error', 'Gagal mengubah data.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $schedule = schedule::find($id);
        $schedule->delete();

        return redirect()->route('staff.schedules.index')->with('success', 'Jadwal berhasil dihapus.');
    }

    public function exportExcel()
    {
        return Excel::download(new ScheduleExport, 'schedules.xlsx');
    }

    public function trash()
    {
        $scheduleTrash = Schedule::onlyTrashed()->with(['cinema', 'movie'])->onlyTrashed()->get();
        return view('staff.schedule.trash', compact('scheduleTrash'));
    }

    public function restore($id)
    {
        $schedule = schedule::onlyTrashed()->find($id);
        $schedule->restore();
        return redirect()->route('staff.schedules.index')->with('success', 'Berhasil mengembalikan data.');
    }

    public function deletePermanent($id)
    {
        $schedule =schedule::onlyTrashed()->find($id);
        $schedule->forceDelete();
        return redirect()->back()->with('success', 'Berhasil menghapus seutuhnya.');
    }
}
