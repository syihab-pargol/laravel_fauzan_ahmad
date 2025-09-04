<?php
// app/Http/Controllers/PasienController.php
namespace App\Http\Controllers;

use App\Models\Pasien;
use App\Models\RumahSakit;
use Illuminate\Http\Request;

class PasienController extends Controller {
    public function index(Request $request) {
        $rumahSakit = RumahSakit::all();
        $query = Pasien::with('rumahSakit');

        if ($request->has('rumah_sakit_id') && $request->rumah_sakit_id != '') {
            $query->where('rumah_sakit_id', $request->rumah_sakit_id);
        }

        $data = $query->get();
        return view('pasien.index', compact('data','rumahSakit'));
    }

    public function store(Request $request) {
        Pasien::create($request->all());
        return redirect()->back();
    }

    public function update(Request $request, $id) {
        Pasien::findOrFail($id)->update($request->all());
        return redirect()->back();
    }

    public function destroy($id) {
        Pasien::destroy($id);
        return response()->json(['success' => true]);
    }
}
