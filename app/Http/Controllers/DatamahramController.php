<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MahraForm;
use Illuminate\Support\Facades\Auth;


class DatamahramController extends Controller
{
    public function index() {
        $mahrams = MahraForm::all();
        return view('datamahram', compact('mahrams'))->with('active', 'datamahram');
    }

    public function updateApproval ($id, $status) {
        $mahram = MahraForm::findOrFail($id);
        $mahram->is_approved = $status;
        $mahram->approved_by = ($status == 1) ? Auth::user()->nama_lengkap : null;
        $mahram->save();

        return redirect()->back()->with('success', 'Status berhasil diperbarui');
    }

    public function cetakKartu($id) {
        $data = MahraForm::find($id);

        if (!$data->is_approved) {
            return redirect()->back()->with('error', 'Data belum dikonfirmasi.');
        }

        return view('mahram.cetak', compact('data'));
    }
}
