<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use App\Models\Schedule;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\MovieExport;
use Yajra\DataTables\Facades\DataTables;

class MovieController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     */
    public function index()
    {
        $movies = Movie::all();
        return view('admin.movie.index', compact('movies'));
    }

    public function datatables()
    {
        // jika data yang diambil tidak ada relasi gunakan query() untuk menyiapkan, jika ada relasi gunakan wirh([]) : Movie::with(['schedules])
        // query() : menyiapkan query eloquent model untuk dipake di datatables
        $movie = Movie::query();
        // of() : mengambil query eloquent dari model yang akan diproses datanya
        return DataTables::of($movie)
            // memunculkan angka 1=dst di table
            ->addIndexColumn()
            // addColumn('', function) : membuat column, menyajikan data selain data asli dari db
            ->addColumn('imgPoster', function ($movie) {
                $imgUrl = asset('storage/' . $movie['poster']);
                return '<img src="' . $imgUrl . '" width="120">';
            })
            ->addColumn('activeBadge', function ($movie) {
                if ($movie['actived'] == 1) {
                    return '<span class="badge badge-success">Aktif</span>';
                } else {
                    return '<span class="badge badge-secondary">Non Aktif</span>';
                }
            })
            ->addColumn('btnActions', function ($movie) {
                $btnDetail = ' <button type="button" class="btn btn-secondary me-2" onclick=\'showModal(' . json_encode($movie) . ')\'>Detail</button>';

                $btnEdit = ' <a href="' . route('admin.movies.edit', $movie['id']) . '" class="btn btn-primary me-2">Edit</a>';

                $btnDelete = ' <form action="' . route('admin.movies.delete', $movie['id']) . '" method="POST">' .
                    csrf_field() .
                    method_field('DELETE') . '
                    <button type="submit" class="btn btn-danger">Hapus</button>
                    </form>';

                if ($movie['actived'] == 1) {
                    $btnDeactivate = '<form action="' . route('admin.movies.deactivate', $movie->id) . '" method="POST">' .
                        csrf_field() .
                        method_field('PATCH') . '
                        <button type="submit" class="btn btn-danger">Non Aktif</button>
                        </form>';
                } else {
                    $btnDeactivate = '';
                }

                return '<div class="d-flex gap-2">' . $btnDetail . $btnEdit . $btnDelete . $btnDeactivate . '</div>';
            })
            // daftarkan nama dari addColumn untuk dipanggil di JS datatables nya
            ->rawColumns(['imgPoster', 'activeBadge', 'btnActions'])
            // ubah query jadi json agar bisa di baca JS datatables
            ->make(true);
    }

    public function home()
    {
        $movies = Movie::where('actived', 1)->orderBy('created_at', 'desc')->limit(4)->get();
        return view('home', compact('movies'));
    }

    public function homeMovies(Request $request)
    {
        $nameMovie = $request->search_movie;
        if($nameMovie != ""){
            $movies = Movie::where('title', 'LIKE', '%'.$nameMovie. '%')->where
            ('actived', 1)->orderBy('created_at', 'DESC')->get();

        }else{
              $movies = Movie::where('actived', 1)->orderBy('created_at', 'desc')->get();

        }
         return view('movies', compact('movies'));
        }


    public function movieSchedule($movie_id,request $request)
    {
        $sortirHarga = request()->sortirHarga;

        if ($sortirHarga) {
            // with (['namerelasi']) : untuk mengambil relasi
            $movie = Movie::where('id', $movie_id)->with(['schedules' => function ($q)
             use($sortirHarga) {
                // $q adalah alias dari relasi schedules
                // karna $sortir di luar function maka di bawa masuk dengan use
                $q->orderBy('price', $sortirHarga);
            }, 'schedules.cinema'])->first();
        } else{
            $movie = Movie::where('id', $movie_id)->with(['schedules', 'schedules.cinema'])->first();
        }
        $sortirAlfabet = $request->sortirAlfabet;
                    if ($sortirAlfabet) {
                        $movie->schedules = $movie->schedules->sortBy(function($schedule) {
                            return $schedule->cinema->  name;
                        });values();
                    }elseif ($sortirAlfabet == 'DESC') {
                        $movie->schedules = $movie->schedules->sortByDesc(function($schedule) {
                            return $schedule->cinema->name;
                        });values();
                    }
                    return view('schedule.detail-film', compact('movie'));
    }

    /**
     * Show the form for creating a new resource.
     *
     */
    public function create()
    {
        return view('admin.movie.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     */
    public function store(Request $request)
    {
        // dd() untuk pengecekan data
        //$request->all() : smua data dari request form
        //dd($request->all());
        $request->validate([
            'title' => 'required',
            'duration' => 'required',
            'genre' => 'required',
            'director' => 'required',
            'age_rating' => 'required',
            //mimes: memastikan ekstensi file (bentuk file yang boleh di upload)
            'poster' => 'required|mimes:jpg,jpeg,png,svg,webp',
            'description' => 'required|min:10'
        ], [
            'title.required' => 'Judul Film Harus Diisi',
            'duration.required' => 'Durasi Film Harus Diisi',
            'genre.required' => 'Genre Film Harus Diisi',
            'director.required' => 'Sutradara  Harus Diisi',
            'age_rating.required' => 'Usia minimal Harus Diisi',
            'poster.required' => 'Poster Harus Diisi',
            'poster.mimes' => 'Poster harus berbentuk JPG/JPEG/PNG/SVG/WEBP',
            'description.required' => 'Sinopsis Harus Diisi',
            'description.min' => 'sinopsis minimal diisi minimal 10 karakter'
        ]);
        //ambil file dari input
        $poster = $request->file('poster');
        //buat nama file yang akan di sikpan di folder punlic/storage
        //nama di buat baru dan unik untuk menghindari duplikasi file : <acak>-poster.jpg contoh nama barunya
        //getClientsOriginalExtension(): mengambil ekstensi file yang di upload
        $namaFile = rand(1, 10) . "-poster." . $poster->getClientOriginalExtension();
        //simpan file ke folder public/store
        //storeAd("namafolder", namafile, "visilibity")
        //visilibity : public/private (disesuaikan file bole ditampilin atau engga)
        $path = $poster->storeAs("poster", $namaFile, "public");

        $createData = Movie::create([
            'title' => $request->title,
            'duration' => $request->duration,
            'genre' => $request->genre,
            'director' => $request->director,
            'age_rating' => $request->age_rating,
            'poster' => $path,
            'description' => $request->description,
            'actived' => 1
        ]);
        if ($createData) {
            return redirect()->route('admin.movies.index')->with('success', 'berhasil tambah data bioskop');
        } else {
            return redirect()->back()->with('error', 'gagal tambah data bioskop');
        }
    }

    /**
     * Display the specified resource.
     *
     */
    public function show(Movie $movie)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     */
    public function edit($id)
    {
        $movie = Movie::find($id);
        return view('admin.movie.edit', compact('movie'));
    }

    /**
     * Update the specified resource in storage.
     *
     */
    public function update(Request $request, $id)
    {
        // dd() untuk pengecekan data
        //$request->all() : smua data dari request form
        //dd($request->all());
        $request->validate([
            'title' => 'required',
            'duration' => 'required',
            'genre' => 'required',
            'director' => 'required',
            'age_rating' => 'required',
            //mimes: memastikan ekstensi file (bentuk file yang boleh di upload)
            'poster' => 'mimes:jpg,jpeg,png,svg,webp',
            'description' => 'required|min:10'
        ], [
            'title.required' => 'Judul Film Harus Diisi',
            'duration.required' => 'Durasi Film Harus Diisi',
            'genre.required' => 'Genre Film Harus Diisi',
            'director.required' => 'Sutradara  Harus Diisi',
            'age_rating.required' => 'Usia minimal Harus Diisi',
            'poster.required' => 'Poster Harus Diisi',
            'poster.mimes' => 'Poster harus berbentuk JPG/JPEG/PNG/SVG/WEBP',
            'description.required' => 'Sinopsis Harus Diisi',
            'description.min' => 'sinopsis minimal diisi minimal 10 karakter'
        ]);
        //ambil data sblmnya
        $movie = Movie::find($id);
        //cek jika ada poster baru
        if ($request->file('poster')) {
            $posterSebelumnya = storage_path('app/public/' . $movie['poster']);
            if (file_exists($posterSebelumnya)) {
                unlink($posterSebelumnya);
            }
            $poster = $request->file('poster');
            $namaFile = rand(1, 10) . "-poster." . $poster->getClientOriginalExtension();
            $path = $poster->storeAs("poster", $namaFile, "public");

        }

        $createData = Movie::where('id', $id)->update([
            'title' => $request->title,
            'duration' => $request->duration,
            'genre' => $request->genre,
            'director' => $request->director,
            'age_rating' => $request->age_rating,
            'poster' => $path ?? $movie['poster'],
            'description' => $request->description,
            'actived' => 1
        ]);
        if ($createData) {
            return redirect()->route('admin.movies.index')->with('success', 'berhasil mengubah data bioskop');
        } else {
            return redirect()->back()->with('error', 'gagal mengubah data bioskop');
        }

    }

    /**
     * Remove the specified resource from storage.
     *
     */
    public function destroy($id)
    {
        $schedules = Schedule::where('movie_id', $id)->count();
        if ($schedules) {
            return redirect()->route('admin.movies.index')->with('error','Tidak dapat menghapus data bisokop! Data tertaut dengan jadwal tayang');
        }

        $movie = Movie::find($id);
        $movie->delete();
        return redirect()->route('admin.movies.index')->with('success', 'Berhasil hapus data!');
    }

    public function deactive($id)
    {
        $movie = Movie::find($id);
        if (!$movie) {
            return redirect()->back()->with('error', 'Film tidak ditemukan');
        }
        $movie->update(['actived' => 0]);
        return redirect()->route('admin.movies.index')->with('success', 'Berhasil non-aktif data film!');
    }

    public function exportExcel()
    {
        $fileName = 'data-film.xlsx';
        return Excel::download(new MovieExport, $fileName);
    }

   public function trash()
    {
        // Mengambil semua data film yang dihapus
        $movieTrash = Movie::onlyTrashed()->get();
        // Menampilkan view dengan data film yang dihapus
        return view('admin.movie.trash', compact('movieTrash'));
    }


    public function restore($id)
    {
        // Mengambil data film yang dihapus berdasarkan ID
        $movie = Movie::onlyTrashed()->find($id);
        // Mengembalikan data film
        $movie->restore();
        // Redirect ke halaman index dengan pesan sukses
        return redirect()->route('admin.movies.index')->with('success','Berhasil mengembalikan data!');
    }

    /**
     * Method ini digunakan untuk menghapus permanen data film.
     */
    public function deletePermanent($id)
    {
        // Mengambil data film yang dihapus berdasarkan ID
        $movie = Movie::onlyTrashed()->find($id);
        // Menghapus permanen data film
        $movie->forceDelete();
        // Redirect kembali ke halaman sebelumnya dengan pesan sukses
        return redirect()->back()->with('success','Berhasil menghapus data seutuhnya!');

        // Jika film memiliki poster, hapus juga file posternya
        if ($movie->poster != null) {
            $posterSebelumnya = storage_path('app/public/' . $movie->poster);
            if (file_exists($posterSebelumnya)) {
                unlink($posterSebelumnya);
            }
        }
    }

    public function chart(){
        $movieActive = Movie::where('actived', 1)->count();
        $movieNonActive = Movie::where('actived', 0)->count();

        $data = [$movieActive, $movieNonActive];
        return response()->json([
            'data' => $data
        ]);
    }
}
