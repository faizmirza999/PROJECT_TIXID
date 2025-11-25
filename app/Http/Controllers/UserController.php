<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\UserExport;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{

    public function register(Request $request)
    {
        // Request $request : mengambil value request/input
        // dd() : debugging, cek data sblm proses
        // dd($request->all());

        $request->validate([
            // format : 'name_input' => 'validasi'
            'first_name' => 'required|min:3',
            'last_name' => 'required|min:3',
            // email:dns memastikan email valid
            'email' => 'required|email:dns',
            'password' => 'required',
        ], [
            'first_name.required' => 'Nama depan wajib diisi',
            'first_name.min' => 'Nama depan diisi minimal 3 karakter',
            'last_name.required' => 'Nama belakang wajib diisi',
            'last_name.min' => 'Nama belakang diisi minimal 3 karakter',
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Email diisi dengan data valid',
            'password.required' => 'Password wajib diisi'
        ]);
        // eloquent (model user) -> create (menambah data baru
        $createData = User::create([
            'name' => $request->first_name . "" . $request->last_name,
            'email' => $request->email,
            // enkripsi data : merubah menjadi karakter acak, tidak ada yg bisa tahu isi datanya : hash:make
            'password' => Hash::make($request->password),
            // role diisi langsung sebagai user agar tidak bisa akses admin / staff  bagi pendaftar akun
            'role' => 'user'
        ]);
        // redirect : mengarahkan ke halaman tertentu
        if ($createData) {
            return redirect() -> route ('login') -> with('success', 'Register berhasil, silahkan login');
        } else {
            return redirect() ->back () -> with('error', 'Error, silahkan coba lagi');
        }

    }

    public function loginAuth(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'email' => 'required',
            'password' => 'required'
        ], [
            'email.required' => 'Email wajib diisi',
            'password.required' => 'Password wajib diisi'
        ]);
        $data = $request->only(['email', 'password']);
        if (Auth::attempt($data)) {
            if (Auth::user()->role == 'admin') {
                return redirect()->route('admin.dashboard')->with('success', 'Berhasil login');
            }elseif (Auth::user()->role == 'staff') {
                return redirect()->route('staff.dashboard')->with('success', 'Berhasil login');
            }else {
                return redirect()->route('home')->with('success', 'Berhasil login');
            }
        } else {
            return redirect()->back()->with('error', 'Gagal pastikan email dan password sesuai');
        }
    }

    public function logout()
    {
        Auth::logout();
        return redirect() -> route ('home') -> with('logout','Anda sudah logout! silahkan login kembali untuk akses lengkap');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::whereIn('role', ['admin','staff'])->get();
        return view('admin.user.index', compact('users'));
    }

    public function datatables()
    {
 $user = User::query();
        return datatables()->of($user)
            ->addIndexColumn()
            ->addColumn('actions', function($user){
                $btn = '<a href="'.route('admin.users.edit', $user->id).'" class="btn btn-sm btn-primary">Edit</a> ';
                $btn .= '<form method="POST" action="'.route('admin.users.delete', $user->id).'" style="display:inline;">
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
        return view('admin.user.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email'=> 'required',
            'password'=> 'required|min:8',
        ], [
            'name.required'=> 'Nama wajwib diisi',
            'email.required'=> 'Email harus diisi',
            'password.required'=> 'Password wajib diisi',
            'password.min'=> 'Password minimal 8 karakter',
        ]);
        $createData = User::create([
            'name' => $request->name,
            'email'=> $request->email,
            'password'=> Hash::make($request->password),
            'role' => 'staff',
        ]);
        if ($createData) {
            return redirect()->route('admin.users.index')->with('success','Berhasil tambah data Staff!');
        } else {
            return redirect()->back()->with('error','Gagal silahkan coba lagi!');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $user = User::find($id);
        return view('admin.user.edit', compact('user'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required',
            'password' => 'required|min:8',
        ], [
            'name.required'=> 'Nama Staff harus diisi',
            'email.required'=> 'Email harus diisi',
            'password.required'=> 'Password harus diisi',
            'password.min'=> 'Minimal password 8 karakter',
        ]);

        $updateData = User::where('id', $id)->update([
            'name'=> $request->name,
            'email'=> $request->email,
            'password'=> Hash::make($request->password),
        ]);
        if ($updateData) {
            return redirect()->route('admin.users.index')->with('success','Berhasil mengubah data!');
        } else {
            return redirect()->back()->with('error','gagal! silahkan coba lagi');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        User::where ('id', $id)->delete();
        return redirect()->route('admin.users.index')->with('success','Berhasil hapus data!');
    }

    public function exportExcel()
    {
        $fileName = 'data-pengguna.xlsx';
        return Excel::download(new UserExport(), $fileName);
    }

    public function trash()
    {
        $userTrash = User::onlyTrashed()->get();
        return view('admin.user.trash', compact('userTrash'));
    }

    public function restore($id)
    {
        $user = User::onlyTrashed()->find($id);
        $user->restore();
        return redirect()->route('admin.users.index')->with('success','Berhasil mengembalikan data!');
    }

    public function deletePermanent($id)
    {
        $user = User::onlyTrashed()->find($id);
        $user->forceDelete();
        return redirect()->back()->with('success','Berhasil menghapus data seutuhnya!');
    }
}
