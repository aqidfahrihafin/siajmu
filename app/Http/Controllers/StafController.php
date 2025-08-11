<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Staf;
use App\Models\User;
use App\Models\Jabatan;
use Auth;

class StafController extends Controller
{
    public function index()
{
    // Ambil semua staf, beserta relasi jabatan dan user (untuk mendapatkan role)
    $data = Staf::with(['jabatan', 'user'])->get();

    return view('staf.staf', compact('data'));
}

    public function tambah (){
        $dataJabatan = Jabatan::all();
        return view('staf.tambah', compact('dataJabatan'));
    }

    public function simpan (Request $request){
        $dataJabatan = Jabatan::findOrFail($request->id_jabatan);
        //dd($request->all());
        $userData = [
            'nama' => $request->input('nama'),
            'username' => $request->input('nama'),
            'password' => bcrypt($request->input('nama')),
            'role' => strtolower($dataJabatan->kode),
        ];

        // Create user record
        $user = User::create($userData);

        $data = $request->except('_token', 'submit');
        $data['user_id'] = $user->id;

        Staf::create($data);

        return redirect('user/staf');
    }

    public function edit ($id){
        $data = Staf::findOrFail($id);
        $dataJabatan = Jabatan::all();
        return view('staf.edit', compact('data', 'dataJabatan'));
    }

    public function update (Request $request, $id){
        $dataJabatan = Jabatan::findOrFail($request->id_jabatan);

        $data = Staf::findOrFail($id);
        $data->nama = $request->nama;
        $data->save();

        $user = User::findOrFail($data->user_id);
        $user->nama = $data->nama;
        $user->role = strtolower($dataJabatan->kode);
        $user->save();

        return redirect('user/staf');
    }
    
    
public function reset($id)
{
    $staf = Staf::findOrFail($id);
    $user = User::findOrFail($staf->user_id);

    // Reset password ke nama staf
    $user->password = bcrypt($staf->nama);

    // Tambahan: update ulang role dari jabatan
    $dataJabatan = Jabatan::findOrFail($staf->id_jabatan);
    $user->role = strtolower($dataJabatan->kode);

    $user->save();

    return redirect()->route('staf')->with('success', 'Password dan role berhasil direset.');
}

    
    public function delete (Request $request){
        
        $data = Staf::findOrFail($request->id);
        $data->delete();

        $user = User::findOrFail($data->user_id);
        $user->delete();

        return redirect('user/staf');
    }
}
