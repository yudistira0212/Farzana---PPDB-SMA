<?php

namespace App\Http\Controllers;

use App\Models\AlurPendaftaran;
use App\Models\CalonPeserta;
use App\Models\CategoryBiaya;
use App\Models\CategoryPersyaratan;
use App\Models\Jadwal;
use App\Models\JadwalTest;
use App\Models\Siswa;
use Database\Seeders\CategoryPersyaratanSeeder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LandingController extends Controller
{
    public function index()
    {
        return view('user.index');
    }
    public function daftar()
    {
        return view('user.daftar');
    }
    public function syarat_pendaftaran()
    {
        $data['category'] = CategoryPersyaratan::orderBy('id', 'ASC')->get();
        return view('user.syarat_pendaftaran', compact('data'));
    }
    public function jadwal()
    {
        $data = Jadwal::first();
        return view('user.jadwal', compact('data'));
    }
    public function biaya()
    {
        $data['category'] = CategoryBiaya::orderBy('id', 'ASC')->get();
        return view('user.biaya', compact('data'));
    }
    public function alur_pendaftaran()
    {
        $data = AlurPendaftaran::first();
        return view('user.alur_pendaftaran', compact('data'));
    }
    public function cek_status_pendaftaran()
    {
        if (isset($_GET['pencarian'])) {
            if ($_GET['pencarian'] == '') {
                $data = null;
            } else {
                $data = DB::table('calon_pesertas as cp')
                    ->select('cp.*', 's.*')
                    ->join('siswas as s', 's.id', 'cp.id_siswa')
                    ->orWhere('s.nama_lengkap', 'like', '%' . $_GET['pencarian'] . '%')
                    ->orWhere('s.nisn', 'like', '%' . $_GET['pencarian'] . '%')
                    ->orWhere('s.no_kk', 'like', '%' . $_GET['pencarian'] . '%')
                    ->orWhere('cp.no_pendaftaran', 'like', '%' . $_GET['pencarian'] . '%')
                    ->orWhere('cp.no_peserta', 'like', '%' . $_GET['pencarian'] . '%')
                    ->get();
            }
        } else {
            $data = null;
        }
        $jadwaltest = JadwalTest::first();
        return view('user.cek_status_daftar', compact('data', 'jadwaltest'));
    }
    public function form_pendaftaran_siswa(Request $request)
    {
        try {
            if ($request->name == null) {
                return redirect()
                    ->back()->withInput() // Mengembalikan data input ke form
                    ->with(['error' => 'Gagal, nama lengkap masih kosong']);
            } elseif ($request->tempat_lahir == null) {
                return redirect()
                    ->back()->withInput() // Mengembalikan data input ke form
                    ->with(['error' => 'Gagal, tempat lahir masih kosong']);
            } elseif ($request->tanggal_lahir == null) {
                return redirect()
                    ->back()->withInput() // Mengembalikan data input ke form
                    ->with(['error' => 'Gagal, tanggal lahir masih kosong']);
            } elseif ($request->jenis_kelamin == null) {
                return redirect()
                    ->back()->withInput() // Mengembalikan data input ke form
                    ->with(['error' => 'Gagal, jenis kelamin masih kosong']);
            } elseif ($request->telepon == null) {
                return redirect()
                    ->back()->withInput() // Mengembalikan data input ke form
                    ->with(['error' => 'Gagal, telepon masih kosong']);
            } elseif ($request->alamat_sekarang == null) {
                return redirect()
                    ->back()->withInput() // Mengembalikan data input ke form
                    ->with(['error' => 'Gagal, alamat masih kosong']);
            } elseif ($request->no_kk == null) {
                return redirect()
                    ->back()->withInput() // Mengembalikan data input ke form
                    ->with(['error' => 'Gagal, no kartu keluarga (KK) masih kosong']);
            } elseif ($request->nama_ayah == null) {
                return redirect()
                    ->back()->withInput() // Mengembalikan data input ke form
                    ->with(['error' => 'Gagal, nama ayah masih kosong']);
            } elseif ($request->pekerjaan_ayah == null) {
                return redirect()
                    ->back()->withInput() // Mengembalikan data input ke form
                    ->with(['error' => 'Gagal, pekerjaan ayah masih kosong']);
            } elseif ($request->penghasilan_ayah == null) {
                return redirect()
                    ->back()->withInput() // Mengembalikan data input ke form
                    ->with(['error' => 'Gagal, penghasilan ayah masih kosong']);
            } elseif ($request->nama_ibu == null) {
                return redirect()
                    ->back()->withInput() // Mengembalikan data input ke form
                    ->with(['error' => 'Gagal, nama ibu masih kosong']);
            } elseif ($request->pekerjaan_ibu == null) {
                return redirect()
                    ->back()->withInput() // Mengembalikan data input ke form
                    ->with(['error' => 'Gagal, pekerjaan ibu masih kosong']);
            } elseif ($request->penghasilan_ibu == null) {
                return redirect()
                    ->back()->withInput() // Mengembalikan data input ke form
                    ->with(['error' => 'Gagal, penghasilan ibu masih kosong']);
            } elseif ($request->telepon_ayah == null) {
                return redirect()
                    ->back()->withInput() // Mengembalikan data input ke form
                    ->with(['error' => 'Gagal, nomor telepon ayah/ibu masih kosong']);
            } elseif ($request->telepon_ibu == null) {
                return redirect()
                    ->back()->withInput() // Mengembalikan data input ke form
                    ->with(['error' => 'Gagal, nomor telepon ayah/ibu masih kosong']);
            } elseif ($request->asal_sekolah == null) {
                return redirect()
                    ->back()->withInput() // Mengembalikan data input ke form
                    ->with(['error' => 'Gagal, asal sekolah masih kosong']);
            } elseif ($request->nisn == null) {
                return redirect()
                    ->back()->withInput() // Mengembalikan data input ke form
                    ->with(['error' => 'Gagal, nisn masih kosong']);
            }
            // else if ($request->jurusan == null) {
            //     return redirect()->back() ->withInput() // Mengembalikan data input ke form->with(['error' => 'Gagal, jurusan masih kosong']);
            // }

            elseif ($request->jalur == null) {
                return redirect()
                    ->back()->withInput() // Mengembalikan data input ke form
                    ->withInput() // Mengembalikan data input ke form
                    ->with(['error' => 'Gagal, jalur masih kosong']);
            } elseif ($request->bukti_pembayaran == null) {
                return redirect()
                    ->back()->withInput() // Mengembalikan data input ke form
                    ->with(['error' => 'Gagal, Bukti pembayaran masih kosong']);
            } elseif ($request->file_kk == null) {
                return redirect()
                    ->back()->withInput() // Mengembalikan data input ke form
                    ->with(['error' => 'Gagal, File KK masih kosong']);
            } elseif ($request->file_ktp_ayah == null) {
                return redirect()
                    ->back()->withInput() // Mengembalikan data input ke form
                    ->with(['error' => 'Gagal, File KTP Ayah masih kosong']);
            } elseif ($request->file_ktp_ibu == null) {
                return redirect()
                    ->back()->withInput() // Mengembalikan data input ke form
                    ->with(['error' => 'Gagal, File KTP Ibu masih kosong']);
            } elseif ($request->file_akta == null) {
                return redirect()
                    ->back()->withInput() // Mengembalikan data input ke form
                    ->with(['error' => 'Gagal, File Akta Kelahiran masih kosong']);
            }

            // if ($request->ijazah) {
            // } else {
            //     return redirect()->back() ->withInput() // Mengembalikan data input ke form->with(['error' => 'Gagal, Ijazah masih kosong']);
            // }

            if ($request->photo) {
            } else {
                return redirect()
                    ->back()->withInput() // Mengembalikan data input ke form
                    ->with(['error' => 'Gagal, Foto masih kosong']);
            }
            $Siswa = Siswa::create([
                'ijazah' => $request->ijazah,
                'piagam' => $request->piagam,
                'bukti_pembayaran' => $request->bukti_pembayaran, // baru di tambahkan
                'photo' => $request->file_foto,
                'nama_lengkap' => $request->name,
                'nik' => $request->nik, // baru di tambahkan
                'no_akta_lahir' => $request->no_akta_lahir, // baru di tambahkan
                'kebutuhan_khusus' => $request->kebutuhan_khusus, // baru di tambahkan
                'tempat_lahir' => $request->tempat_lahir,
                'tanggal_lahir' => date('Y-m-d', strtotime($request->tanggal_lahir)),
                'jenis_kelamin' => $request->jenis_kelamin,
                'nisn' => $request->nisn,
                'email' => $request->email,
                'telepon' => $request->telepon,
                'asal_sekolah' => $request->asal_sekolah,
                'alamat' => $request->alamat_sekarang,
                'kecamatan' => $request->kecamatan, // baru di tambahkan
                'kab_kota' => $request->kab_kota, // baru di tambahkan
                'jumlah_saudara' => $request->jumlah_saudara, // baru di tambahkan
                'anak_ke' => $request->anak_ke, // baru di tambahkan
                'tinggi_badan' => $request->tinggi_badan, // baru di tambahkan
                'berat_badan' => $request->berat_badan, // baru di tambahkan
                'jarak_tempat_tinggal' => $request->jarak_tempat_tinggal, // baru di tambahkan
                'transportasi' => $request->transportasi, // baru di tambahkan
                'waktu_tempuh' => $request->waktu_tempuh, // baru di tambahkan
                'no_kk' => $request->no_kk,

                'nama_ayah' => $request->nama_ayah,
                'agama_ayah' => $request->agama_ayah, // baru di tambahkan
                'kebutuhan_khusus_ayah' => $request->kebutuhan_khusus_ayah, // baru di tambahkan
                'pekerjaan_ayah' => $request->pekerjaan_ayah,
                'penghasilan_ayah' => $request->penghasilan_ayah, // baru di tambahkan
                'pendidikan_terakhir_ayah' => $request->pendidikan_terakhir_ayah, // baru di tambahkan
                'telepon_ayah' => $request->telepon_ayah,

                'nama_ibu' => $request->nama_ibu,
                'agama_ibu' => $request->agama_ibu, // baru di tambahkan
                'kebutuhan_khusus_ibu' => $request->kebutuhan_khusus_ibu, // baru di tambahkan
                'pekerjaan_ibu' => $request->pekerjaan_ibu,
                'penghasilan_ibu' => $request->penghasilan_ibu, // baru di tambahkan
                'pendidikan_terakhir_ibu' => $request->pendidikan_terakhir_ibu, // baru di tambahkan
                'telepon_ibu' => $request->telepon_ibu,

                'nama_wali' => $request->nama_wali,
                'agama_wali' => $request->agama_wali, // baru di tambahkan
                'kebutuhan_khusus_wali' => $request->kebutuhan_khusus_wali, // baru di tambahkan
                'pekerjaan_wali' => $request->pekerjaan_wali,
                'penghasilan_wali' => $request->penghasilan_wali, // baru di tambahkan
                'pendidikan_terakhir_wali' => $request->pendidikan_terakhir_wali, // baru di tambahkan
                'telepon_wali' => $request->telepon_wali,

                'penghasilan_perbulan' => $request->penghasilan_ayah + $request->penghasilan_ibu,
                'jenis_prestasi' => $request->jenis_prestasi, // baru di tambahkan
                'tingkat_prestasi' => $request->tingkat_prestasi,
                'nama_prestasi' => $request->nama_prestasi, // baru di tambahkan
                'tahun_prestasi' => $request->tahun_prestasi, // baru di tambahkan
                'Penyelenggaraan' => $request->Penyelenggaraan, // baru di tambahkan

                //file
                'file_kk' => $request->file_kk,
                'file_ktp_ayah' => $request->file_ktp_ayah,
                'file_ktp_ibu' => $request->file_ktp_ibu,
                'file_ktp_wali' => $request->file_ktp_wali,
                'file_akta' => $request->file_akta,
            ]);
            $max_id = DB::table('calon_pesertas as d')->select('d.*')->latest('no_peserta')->first();
            if ($max_id == null) {
                $max_id = '000001';
            } else {
                $max_id = explode('-', $max_id->no_peserta);
                $max_id = (int) $max_id[1] + 1;
            }
            $number = sprintf('%05s', $max_id);
            $CalonPeserta = CalonPeserta::create([
                'jalur' => $request->jalur,
                'no_peserta' => 'SMPIT-' . $number,
                'no_pendaftaran' => 'REG-' . $number,
                'jurusan' => $request->jurusan,
                'status' => 'Calon Pendaftar',
                'id_siswa' => $Siswa->id,
            ]);

            if ($request->photo != null) {
                if ($request->hasFile('photo')) {
                    $file = $request->file('photo');
                    $filename = 'foto_' . $Siswa->id . '_' . $Siswa->nama_lengkap . '.' . $file->getClientOriginalExtension();
                    $request->file('photo')->move('assets/uploads/calon siswa/', $filename);
                    $Siswa->photo = $filename;
                    $Siswa->save();
                }
            }
            if ($request->bukti_pembayaran != null) {
                if ($request->hasFile('bukti_pembayaran')) {
                    $file = $request->file('bukti_pembayaran');
                    $filename = 'bukti_pembayaran_' . $Siswa->id . '_' . $Siswa->nama_lengkap . '.' . $file->getClientOriginalExtension();
                    $request->file('bukti_pembayaran')->move('assets/uploads/calon siswa/', $filename);
                    $Siswa->bukti_pembayaran = $filename;
                    $Siswa->save();
                }
            }
            if ($request->piagam != null) {
                if ($request->hasFile('piagam')) {
                    $file = $request->file('piagam');
                    $filename = 'piagam_' . $Siswa->id . '_' . $Siswa->nama_lengkap . '.' . $file->getClientOriginalExtension();
                    $request->file('piagam')->move('assets/uploads/calon siswa/', $filename);
                    $Siswa->piagam = $filename;
                    $Siswa->save();
                }
            }
            if ($request->file_kk != null) {
                if ($request->hasFile('file_kk')) {
                    $file = $request->file('file_kk');
                    $filename = 'file_kk_' . $Siswa->id . '_' . $Siswa->nama_lengkap . '.' . $file->getClientOriginalExtension();
                    $request->file('file_kk')->move('assets/uploads/calon siswa/', $filename);
                    $Siswa->file_kk = $filename;
                    $Siswa->save();
                }
            }
            if ($request->file_ktp_ayah != null) {
                if ($request->hasFile('file_ktp_ayah')) {
                    $file = $request->file('file_ktp_ayah');
                    $filename = 'file_ktp_ayah_' . $Siswa->id . '_' . $Siswa->nama_lengkap . '.' . $file->getClientOriginalExtension();
                    $request->file('file_ktp_ayah')->move('assets/uploads/calon siswa/', $filename);
                    $Siswa->file_ktp_ayah = $filename;
                    $Siswa->save();
                }
            }
            if ($request->file_ktp_ibu != null) {
                if ($request->hasFile('file_ktp_ibu')) {
                    $file = $request->file('file_ktp_ibu');
                    $filename = 'file_ktp_ibu_' . $Siswa->id . '_' . $Siswa->nama_lengkap . '.' . $file->getClientOriginalExtension();
                    $request->file('file_ktp_ibu')->move('assets/uploads/calon siswa/', $filename);
                    $Siswa->file_ktp_ibu = $filename;
                    $Siswa->save();
                }
            }
            if ($request->file_ktp_wali != null) {
                if ($request->hasFile('file_ktp_wali')) {
                    $file = $request->file('file_ktp_wali');
                    $filename = 'file_ktp_wali_' . $Siswa->id . '_' . $Siswa->nama_lengkap . '.' . $file->getClientOriginalExtension();
                    $request->file('file_ktp_wali')->move('assets/uploads/calon siswa/', $filename);
                    $Siswa->file_ktp_wali = $filename;
                    $Siswa->save();
                }
            }
            if ($request->file_akta != null) {
                if ($request->hasFile('file_akta')) {
                    $file = $request->file('file_akta');
                    $filename = 'file_akta_' . $Siswa->id . '_' . $Siswa->nama_lengkap . '.' . $file->getClientOriginalExtension();
                    $request->file('file_akta')->move('assets/uploads/calon siswa/', $filename);
                    $Siswa->file_akta = $filename;
                    $Siswa->save();
                }
            }
            return redirect()
                ->route('cek_status_pendaftaran')
                ->with(['success' => 'Berhasil mengirim data']);
        } catch (\Throwable $th) {
            return redirect()
                ->back()->withInput()
                ->with(['error' => 'Gagal, Periksa kembali data yang anda kirim']);
        }
    }
    public function print_kartu_peserta($nama_lengkap, $id)
    {
        $data = DB::table('siswas as cp')->select('s.*', 'cp.*')->join('calon_pesertas as s', 's.id_siswa', 'cp.id')->where('s.id_siswa', $id)->first();
        return view('user.print_kartu_peserta', compact('data'));
    }
}
