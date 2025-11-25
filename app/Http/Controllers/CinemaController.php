<?php

namespace App\Http\Controllers;

use App\Models\Cinema;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\CinemaExport;
use App\Models\Schedule;
use Yajra\DataTables\Facades\DataTables;

class CinemaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cinemas = Cinema::all(); //mengambil semua data
        // dd($cinemas);
        // compact adalah fungsi untuk mengirim data ke view
        // return view('admin.cinema.index', compact('cinemas'));
        //isi compact sama dengan nama variabel
        return view('admin.cinema.index', compact('cinemas'));
    }

    public function datatables(){
        $cinema = Cinema::query();
        return datatables()->of($cinema)
        ->addIndexColumn()
        ->addColumn('actions', function($cinema){
            $btn = '<a href="'.route('admin.cinemas.edit', $cinema->id).'" class="btn btn-sm btn-primary">Edit</a> ';
            $btn .= '<form method="POST" action="'.route('admin.cinemas.delete', $cinema->id).'" style="display:inline;">
            '.csrf_field().'
            '.method_field("DELETE").'
            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm(\'Apakah anda yakin ingin menghapus data ini?\')">Hapus</button>
            </form>';
            return $btn;
        })
        ->rawColumns(['actions'])
        ->make(true);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.cinema.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'location'=> 'required|min:10',
        ], [
            'name.required'=> 'Nama Bioskop harus diisi',
            'location.required'=> 'Lokasi Bioskop harus diisi',
            'location.min'=> 'Lokasi Bioskop minimal 10 karakter',
        ]);
        $createData = Cinema::create([
            'name' => $request->name,
            'location'=> $request->location,
        ]);
        if ($createData) {
            return redirect()->route('admin.cinemas.index')->with('success','Berhasil tambah data Bioskop!');
        } else {
            return redirect()->back()->with('error','Gagal silahkan coba lagi!');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Cinema $cinema)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit( $id)
    {
       $cinema = Cinema::find($id);
       return view('admin.cinema.edit', compact('cinema'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request-> validate([
            'name' => 'required',
            'location'=> 'required|min:10',
        ], [
            'name.required'=> 'Nama Bioskop harus diisi',
            'location.required'=> 'Lokasi Bioskop harus diisi',
            'location.min'=> 'Lokasi Bioskop minimal 10 karakter',
        ]);
        $updateData = Cinema::where('id', $id)->update([
            'name' => $request->name,
            'location'=> $request->location,
        ]);
        if ($updateData) {
            return redirect()->route('admin.cinemas.index')->with('success','Berhasil update data Bioskop!');
        } else {
            return redirect()->back()->with('error','Gagal silahkan coba lagi!');
        }

    }

      public function destroy($id)
    {
        // count() -> menghitung jumlah data
       $schedules = Schedule::where('cinema_id', $id)->count();
       if($schedules > 0){
        return redirect()->route('admin.cinemas.index')->with
        ('error', 'Gagal hapus data, data bioskop masih memiliki jadwal tayang!');
       }
    //sblm di hapus dicek dulu apakah ada relasi dgn tabel lain
       Cinema::where('id', $id)->delete();
        return redirect()->route('admin.cinemas.index')->with('success', 'Berhasil hapus data!');
}
public function exportExcel()
     {
        $fileName = 'data-bioskop.xlsx';
        // memproses donwload
        return Excel::download(new CinemaExport, $fileName);
     }
        public function trash()
    {
        $cinemaTrash = Cinema::onlyTrashed()->get();
        return view('admin.cinema.trash', compact('cinemaTrash'));
    }

    public function restore($id)
    {
        $cinema = Cinema::onlyTrashed()->find($id);
        $cinema->restore();
        return redirect()->route('admin.cinemas.index')->with('success','Berhasil mengembalikan data!');
    }

    public function deletePermanent($id)
    {
        $cinema = Cinema::onlyTrashed()->find($id);
        $cinema->forceDelete();
        return redirect()->back()->with('success','Berhasil menghapus data seutuhnya!');
    }
    public function cinemalist()
    {
        $cinemas = Cinema::all(); //mengambil semua data
        return view('schedule.cinemas', compact('cinemas'));
    }
    public function cinemaSchedules($cinema_id)
    {
        // whereHas('namaRelasi', function($q) {...} = argumen 1 (nama relasi) wajib, argumen 2 (func. untuk filter pada relasi) opsional
        // whereHas('namaRelasi') -> Movie::whereHas('schedules') mengambil data fiulm hanya yang memiliki relasi (memiliki data) schedules
        // whereHas('namaRelasi', function($q) {...} -> Schedule::whereHas('movie', function($q) { $q->where('actived', 1); }) mengambuil data schedules hanya yang memiliki relasi (memiliki data) movie dan ni;ai actived pada movienya 1

        $schedules = Schedule::where('cinema_id', $cinema_id)->with('movie')->whereHas('movie', function($q){
            $q->where('actived', 1);
        })->get();
        return view('schedule.cinema-schedules', compact('schedules'));
    }
}
