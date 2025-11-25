<?php

namespace App\Http\Controllers;

use App\Models\Promo;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PromoExport;

class PromoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $promos = Promo::all();
        return view('staff.promo.index', compact('promos'));
    }

    public function datatables(){
        $promo = Promo::query();
        return datatables()->of($promo)
        ->addIndexColumn()->addColumn('discount', function($promo) {
            if($promo->type == 'percent' )
            {
                return $promo->discount . '%';
            }
            else {
                return 'Rp'. number_format($promo->discount,0,',','.');
            }
        })
        ->addColumn('actions', function($promo){
            $btn = '<a href="'.route('staff.promos.edit', $promo->id).'" class="btn btn-sm btn-primary">Edit</a> ';
            $btn .= '<form method="POST" action="'.route('staff.promos.delete', $promo->id).'" style="display:inline;">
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
        return view('staff.promo.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'promo_code' => 'required',
            'type' => 'required|in:percent,rupiah',
            'discount' => 'required',
        ], [
            'promo_code.required'=> 'Kode Promo harus diisi!',
            'discount.required'=> 'Jumlah Diskon harus diisi!',
        ]);

        if ($request->type == 'percent') {
            $request->validate([
                'discount' => 'required|numeric|min:1|max:100',
            ], [
                'discount.required'=> 'Jumlah Potongan wajib diisi',
                'discount.min'=> 'Jumlah Potongan minimal 1%',
                'discount.max'=> 'Jumlah Potongan maksimal 100%',
            ]);
        } elseif ($request->type == 'rupiah') {
            $request->validate([
                'discount' => 'required|numeric|min:1000',
            ], [
                'discount.required'=> 'Jumlah Potongan wajib diisi',
                'discount.min'=> 'Jumlah Potongan minimal Rp. 1000',
            ]);
        }

        $createData = Promo::create([
            'promo_code' => $request->promo_code,
            'type' => $request->type,
            'discount' => $request->discount,
            'actived' => 1,
        ]);
        if ($createData) {
            return redirect()->route('staff.promos.index')->with('success','Berhasil tambah data Bioskop!');
        } else {
            return redirect()->back()->with('error','Gagal silahkan coba lagi!');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(promo $promo)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $promo = Promo::find($id);
        return view('staff.promo.edit', compact('promo'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'promo_code' => 'required',
            'type' => 'required|in:percent,rupiah',
            'discount' => 'required',
        ], [
            'promo_code.required'=> 'Kode Promo harus diisi!',
            'type.required'=> 'Tipe Promo harus diisi!',
            'discount.required'=> 'Jumlah Diskon harus diisi!',
        ]);

        if ($request->type == 'percent') {
            $request->validate([
                'discount' => 'required|numeric|min:1|max:100',
            ], [
                'discount.required'=> 'Jumlah Potongan wajib diisi',
                'discount.min'=> 'Jumlah Potongan minimal 1%',
                'discount.max'=> 'Jumlah Potongan maksimal 100%',
            ]);
        } elseif ($request->type == 'rupiah') {
            $request->validate([
                'discount' => 'required|numeric|min:1000',
            ], [
                'discount.required'=> 'Jumlah Potongan wajib diisi',
                'discount.min'=> 'Jumlah Potongan minimal Rp. 1000',
            ]);
        }

        $createData = Promo::where('id', $id)->update([
            'promo_code' => $request->promo_code,
            'type' => $request->type,
            'discount' => $request->discount,
            'actived' => 1,
        ]);
        if ($createData) {
            return redirect()->route('staff.promos.index')->with('success','Berhasil mengubah data!');
        } else {
            return redirect()->back()->with('error','gagal! silahkan coba lagi');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $promo = Promo::find($id);
        $promo->delete();

        return redirect()->route('staff.promos.index')->with('success', 'Berhasil menghapus data');
    }

    public function trash()
    {
        $promoTrash = Promo::onlyTrashed()->get();
        return view('staff.promo.trash', compact('promoTrash'));
    }

    public function restore($id)
    {
        $promo = Promo::onlyTrashed()->find($id);
        $promo->restore();
        return redirect()->route('staff.promos.index')->with('success','Berhasil mengembalikan data!');
    }

    public function deletePermanent($id)
    {
        $promo = Promo::onlyTrashed()->find($id);
        $promo->forceDelete();
        return redirect()->back()->with('success','Berhasil menghapus data seutuhnya!');
    }

    public function exportExcel()
    {
        $fileName = 'data-promo.xlsx';
        return Excel::download(new PromoExport, $fileName);
    }
}
