<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Tugas;
use App\Exports\TugasExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class TugasController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if ($user->jabatan == 'admin') {
            $data = [
                'title' => 'Data Tugas',
                'menuAdminTugas' => 'active',
                'tugas' => Tugas::with('user')->get(),
            ];
            return view('admin.tugas.index', $data);
        } else {
            $data = [
                'title' => 'Data Tugas',
                'menuKaryawanTugas' => 'active',
                // Menggunakan first() karena karyawan hanya melihat satu tugas miliknya
                'tugas' => Tugas::with('user')->where('user_id', $user->id)->first(),
            ];
            return view('karyawan.tugas.index', $data);
        }
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah Data Tugas',
            'menuAdminTugas' => 'active',
            'user' => User::where('jabatan', 'user')->where('is_tugas', false)->get(),
        ];
        return view('admin.tugas.create', $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
            'tugas' => 'required',
            'tanggal_mulai' => 'required',
            'tanggal_selesai' => 'required',
        ], [
            'user_id.required' => 'Nama Tidak Boleh Kosong',
            'tugas.required' => 'Tugas Tidak Boleh Kosong',
            'tanggal_mulai.required' => 'Tanggal Mulai Tidak Boleh Kosong',
            'tanggal_selesai.required' => 'Tanggal Selesai Tidak Boleh Kosong',
        ]);

        $user = User::findOrFail($request->user_id);
        $tugas = new Tugas;
        $tugas->user_id = $request->user_id;
        $tugas->tugas = $request->tugas;
        $tugas->tanggal_mulai = $request->tanggal_mulai;
        $tugas->tanggal_selesai = $request->tanggal_selesai;
        $tugas->status = 'Pending'; // Default status saat tugas dibuat
        $tugas->save();

        $user->is_tugas = true;
        $user->save();

        return redirect()->route('tugas')->with('success', 'Tugas Berhasil Ditambahkan');
    }

    public function edit($id)
    {
        $data = [
            'title' => 'Edit Data Tugas',
            'menuAdminTugas' => 'active',
            'tugas' => Tugas::with('user')->findOrFail($id),
        ];
        return view('admin.tugas.update', $data);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'tugas' => 'required',
            'tanggal_mulai' => 'required',
            'tanggal_selesai' => 'required',
        ], [
            'tugas.required' => 'Tugas Tidak Boleh Kosong',
            'tanggal_mulai.required' => 'Tanggal Mulai Tidak Boleh Kosong',
            'tanggal_selesai.required' => 'Tanggal Selesai Tidak Boleh Kosong',
        ]);

        $tugas = Tugas::findOrFail($id);
        $tugas->tugas = $request->tugas;
        $tugas->tanggal_mulai = $request->tanggal_mulai;
        $tugas->tanggal_selesai = $request->tanggal_selesai;
        $tugas->save();

        return redirect()->route('tugas')->with('success', 'Tugas Berhasil Diupdate');
    }

    public function destroy($id)
    {
        $tugas = Tugas::findOrFail($id);
        
        // Cari user terkait sebelum tugas dihapus
        $user = User::where('id', $tugas->user_id)->first();
        if ($user) {
            $user->is_tugas = false;
            $user->save();
        }

        // Hapus file bukti jika ada
        if ($tugas->bukti_tugas) {
            Storage::delete('public/bukti_tugas/' . $tugas->bukti_tugas);
        }

        $tugas->delete();
        return redirect()->route('tugas')->with('success', 'Data Berhasil Dihapus');
    }

    public function excel()
    {
        $filename = now('Asia/Jakarta')->format('d-m-Y_H.i.s');
        return Excel::download(new TugasExport, 'DataTugas_' . $filename . '.xlsx');
    }

    public function pdf()
    {
        $user = Auth::user();
        $filename = now('Asia/Jakarta')->format('d-m-Y_H.i.s');

        if ($user->jabatan == 'admin') {
            $data = [
                'tugas' => Tugas::with('user')->get(),
                'tanggal' => now('Asia/Jakarta')->format('d-m-Y'),
                'jam' => now('Asia/Jakarta')->format('H.i.s'),
            ];
            $pdf = Pdf::loadView('admin.tugas.pdf', $data);
            return $pdf->setPaper('a4', 'landscape')->download('DataTugas_' . $filename . '.pdf');
        } else {
            $data = [
                'tanggal' => now('Asia/Jakarta')->format('d-m-Y'),
                'jam' => now('Asia/Jakarta')->format('H.i.s'),
                'tugas' => Tugas::with('user')->where('user_id', $user->id)->first(),
            ];
            $pdf = Pdf::loadView('karyawan.tugas.pdf', $data);
            return $pdf->setPaper('a4', 'portrait')->download('DataTugas_' . $filename . '.pdf');
        }
    } // Baris ini yang sebelumnya bermasalah

    public function uploadBukti(Request $request, $id)
    {
        $request->validate([
            'bukti_tugas' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'bukti_tugas.required' => 'Wajib mengunggah bukti gambar',
            'bukti_tugas.image' => 'File harus berupa gambar',
            'bukti_tugas.max' => 'Ukuran gambar maksimal 2MB',
        ]);

        $tugas = Tugas::findOrFail($id);

        if ($request->hasFile('bukti_tugas')) {
            // Hapus file lama jika karyawan mengunggah ulang
            if ($tugas->bukti_tugas) {
                Storage::delete('public/bukti_tugas/' . $tugas->bukti_tugas);
            }

            $file = $request->file('bukti_tugas');
            $nama_file = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('public/bukti_tugas', $nama_file);

            $tugas->update([
                'status' => 'Selesai',
                'bukti_tugas' => $nama_file
            ]);
        }

        return redirect()->route('tugas')->with('success', 'Tugas Berhasil Diselesaikan!');
    }

    public function reject($id) {
    $tugas = Tugas::findOrFail($id);
    
    // Hapus file lama di storage
    if ($tugas->bukti_tugas) {
        Storage::delete('public/bukti_tugas/' . $tugas->bukti_tugas);
    }

    $tugas->update([
        'status' => 'Pending',
        'bukti_tugas' => null
    ]);

    return redirect()->route('tugas')->with('success', 'Tugas ditolak, karyawan harus mengirim ulang.');
}
}