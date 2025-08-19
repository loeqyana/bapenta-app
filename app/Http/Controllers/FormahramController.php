<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MahraForm;
use Illuminate\Support\Facades\Storage;
use Session;


class FormahramController extends Controller
{
    
    public function index()
    {
        return view('formahram');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_ortu' => 'required',
            'hubungan' => 'required',
            'nama_mahasiswi' => 'required',
            'prodi' => 'required',
            'kk' => 'required|file',
            'ktp' => 'required|file',
        ]);

        // Pastikan foldernya ada
        if (!file_exists(public_path('uploads/kk'))) {
            mkdir(public_path('uploads/kk'), 0777, true);
        }
        if (!file_exists(public_path('uploads/ktp'))) {
            mkdir(public_path('uploads/ktp'), 0777, true);
        }

        // Simpan file KK & ktp
        $kkPath = $request->file('kk')->store('uploads/kk', 'public');
        $ktpPath = $request->file('ktp')->store('uploads/ktp', 'public');

        $mahram = MahraForm::create([
            'nama_ortu' => $request->nama_ortu,
            'hubungan' => $request->hubungan,
            'nama_mahasiswi' => $request->nama_mahasiswi,
            'prodi' => $request->prodi,
            'kk_file' =>  Storage::url($kkPath),
            'ktp_file' => Storage::url($ktpPath),
            'is_approved' => false,
        ]);

        //$mahram['mahram_id'] = str_pad($mahram->id, 3, '0', STR_PAD_LEFT);
        //$mahram->save();

        //Session::put('mahram_id', $mahram->id);

        return redirect()->route('user.cetak', ['id' => $mahram->id]);
    }

    public function showCard($id)
    {
        $data = MahraForm::findOrFail($id);

        if (!$data->is_approved) {
        return redirect()->back()->with('error', 'Data belum disetujui oleh admin.');
        }

        
        return view('cetak', compact('data'));
    }
    
}
