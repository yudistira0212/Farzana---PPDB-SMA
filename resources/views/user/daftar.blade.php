@extends('layouts.landing')
@section('title')
    Form Pendaftaran
@endsection
@section('css')
    <style>
        .header {
            display: none;
        }

        .carousel {
            display: none;
        }

        .datepicker {
            border-radius: 10px !important;
        }

        .datepicker:active,
        .datepicker:focus {
            border-color: #ff9c22 !important
        }

        #spinner {
            display: none;
        }
    </style>
    <link rel="stylesheet" href="{{ asset('/assets/vendors/bootstrap-datepicker/bootstrap-datepicker.min.css') }}" />
    <link rel="stylesheet" href="{{ asset('../../../assets/css/other/dropify.min.css') }}">
@endsection

@section('script')
    <script src="{{ asset('../../../assets/js/dropify.min.js') }}"></script>
    <script>
        $('.dropify').dropify({
            messages: {
                default: 'Drag or upload your file here',
                replace: 'Drag or upload your file here',
                remove: 'Remove',
                error: 'Error, Check your image properties'
            },
        });
    </script>
    <script src="{{ asset('/assets/vendors/bootstrap-datepicker/bootstrap-datepicker.min.js') }}"></script>
    <script src="{{ asset('/assets/js/datepicker.js') }}"></script>
    <script>
        $('.datepicker').datepicker();

        function send_form_regis() {
            event.preventDefault();
            Swal.fire({
                title: 'Yakin sudah mengisi data dengan benar ?',
                text: 'Cek kembali data pendaftaran anda (Data yang sudah dikirim tidak bisa diedit)',
                icon: 'warning',
                showConfirmButton: true,
                showCancelButton: true,
                cancelButtonText: "Batal",
                confirmButtonText: "Kirim sekarang",
                confirmButtonColor: "#138119",
                cancelButtonColor: "#c8c8c8",
            }).then((result) => {
                if (result.isConfirmed) {
                    $('#form_pendaftaran_siswa').submit();
                }
            })
        }
        $("#form_pendaftaran_siswa").submit(function() {
            document.getElementById('submit_button').disabled = true;
            $('#spinner').attr("style", "display:block");
        });
    </script>
@endsection
@section('content')
    <div class="container-fluid">
        <div class="row px-2 br-1 py-1 mb-5 mt-5" style="background: rgb(230, 230, 230)">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a class="text-decoration-none text-black breadcump-black"
                            href="/">Beranda</a></li>
                    <li class="breadcrumb-item active font-weight-bold text-green" aria-current="page">Form Pendaftaran</li>
                </ol>
            </nav>
        </div>
        <div class="row">
            <div class="col-12 text-center font-weight-bold h4 mb-3">Form Pendaftaran</div>
            <div class="col-12 mb-3">
                <hr class="" style="width: 100px">
            </div>
            <div class="col-12 col-lg-9 col-md-9 mx-auto mb-3">
                <form class="forms-sample" id="form_pendaftaran_siswa" method="POST"
                    action="{{ route('form_pendaftaran_siswa') }}" enctype="multipart/form-data">
                    <div class="card">


                        <div class="card-body">
                            @csrf
                            <label class="font-weight-bold mb-3">Identitas Diri</label>
                            <div class="form-group">
                                <label for="name">Nama Lengkap*</label>
                                <input type="text" class="form-control" id="name" name="name"
                                    value="{{ old('name') }}" placeholder="nama lengkap sesuai ijazah SD/MTs" required>
                            </div>

                            {{-- yang di tambahkan --}}
                            <div class="form-group">
                                <label for="nik">NIK*</label>
                                <input type="number" class="form-control" id="nik" name="nik"
                                    value="{{ old('nik') }}" placeholder="Nomor Induk Kependudukan" required>
                            </div>

                            {{-- yang di tambahkan --}}
                            <div class="form-group">
                                <label for="no_akta_lahir">Nomor Registrasi Akta Lahir*</label>
                                <input type="number" class="form-control" id="no_akta_lahir" name="no_akta_lahir"
                                    value="{{ old('no_akta_lahir') }}" placeholder="Nomor Registrasi Akta Lahir" required>
                            </div>

                            <div class="form-group">
                                <label for="jenis_kelamin">Jenis Kelamin*</label>
                                <select class="form-control" name="jenis_kelamin" style="border-radius: 10px"
                                    data-width="100%">
                                    <option value="" disabled selected>Pilih Jenis Kelamin</option>
                                    <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki
                                    </option>
                                    <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan
                                    </option>
                                </select>
                            </div>
                            <div class="row">
                                <div class="col-12 col-lg-6 col-md-6">
                                    <div class="form-group">
                                        <label for="tempat_lahir">Tempat Lahir*</label>
                                        <input type="text" class="form-control" id="tempat_lahir" name="tempat_lahir"
                                            value="{{ old('tempat_lahir') }}" placeholder="Kota/Kabupten" required>
                                    </div>
                                </div>
                                <div class="col-12 col-lg-6 col-md-6">
                                    <div class="form-group">
                                        <label for="tanggal_lahir">Tanggal Lahir (mm/dd/yyyy)*</label>
                                        <div class="input-group date datepicker">
                                            <input type="text" name="tanggal_lahir" id="tanggal_lahir"
                                                value="{{ old('tanggal_lahir') }}" class="form-control"
                                                placeholder="mm/dd/yyyy" required />
                                            <span class="input-group-addon"><i data-feather="calendar"></i></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="email">Alamat Email (Optional)</label>
                                <input type="email" class="form-control" id="email" name="email"
                                    value="{{ old('email') }}" placeholder="emailmu@gmail.com" required>
                            </div>
                            <div class="form-group">
                                <label for="telepon">Telepon/WA (Aktif)*</label>
                                <input type="number" class="form-control" id="telepon" name="telepon"
                                    value="{{ old('telepon') }}" placeholder="0821 xxxx xxxx" required>
                            </div>
                            <div class="form-group">
                                <label for="alamat_sekarang">Alamat Sekarang*</label>
                                <input name="alamat_sekarang" class="form-control" id="alamat_sekarang" rows="4"
                                    value="{{ old('alamat_sekarang') }}" placeholder="JL. xxxxxx" required></input>
                            </div>


                            {{-- yang di tambahkan --}}
                            <div class="row">

                                <div class="form-group col-6">
                                    <label for="kecamatan">Kecamatan*</label>
                                    <input name="kecamatan" class="form-control" id="kecamatan" rows="4"
                                        value="{{ old('kecamatan') }}" placeholder="Manokwari Barat" required></input>
                                </div>
                                <div class="form-group col-6">
                                    <label for="kab_kota">Kabupaten*</label>
                                    <input name="kab_kota" class="form-control" id="kab_kota" rows="4"
                                        value="{{ old('kab_kota') }}" placeholder="Manokwari" required></input>
                                </div>
                            </div>

                            <div class="row ">

                                <div class="form-group col-md-4 col-6  ">
                                    @php
                                        $transportasi = [
                                            'Jalan Kaki',
                                            'Sepeda',
                                            'Motor',
                                            'Mobil',
                                            'Antar Jemput',
                                            'Angkutan Umum',
                                            'Lainya',
                                        ];
                                    @endphp
                                    <label for="transportasi">Alat Transportasi Ke Sekolah*</label>
                                    <select class="form-control" name="transportasi" id="transportasi"
                                        style="border-radius: 10px" data-width="100%" required>
                                        <option value="" disabled selected>Pilih Alat Transportasi</option>
                                        @foreach ($transportasi as $item)
                                            <option value="{{ $item }}"
                                                {{ old('transportasi') == $item ? 'selected' : '' }}>{{ $item }}
                                            </option>
                                        @endforeach
                                    </select>
                                    {{-- <input name="transportasi" class="form-control" id="transportasi" rows="4"
                                        placeholder="Mobil/bus antar jemput/ojek" required></input> --}}
                                </div>
                                <div class="form-group col-md-4 col-6">
                                    @php
                                        $jarak = ['Kurang dari 5 Km', '5-10 Km', '11-20 Km', '21-30 Km', 'Lebih 30 Km'];
                                    @endphp
                                    <label for="jarak_tempat_tinggal">Jarak Tempuh*</label>
                                    <select class="form-control" name="jarak_tempat_tinggal" id="jarak_tempat_tinggal"
                                        style="border-radius: 10px" data-width="100%" required>
                                        <option value="" disabled selected>Pilih Jarak Tempuh</option>
                                        @foreach ($jarak as $item)
                                            <option value="{{ $item }}"
                                                {{ old('jarak_tempat_tinggal') == $item ? 'selected' : '' }}>
                                                {{ $item }}</option>
                                        @endforeach
                                    </select>
                                    {{-- <input name="jarak_tempat_tinggal" class="form-control" id="jarak_tempat_tinggal"
                                        rows="4" placeholder="5-10 Km" required></input> --}}
                                </div>
                                <div class="form-group col-md-4 col-6">
                                    @php
                                        $waktu = [
                                            'Kurang dari 10 menit',
                                            '10-15 menit',
                                            '15-20 menit',
                                            '20-25 menit',
                                            'Lebih 25 menit',
                                        ];
                                    @endphp
                                    <label for="waktu_tempuh">Waktu Tempuh*</label>
                                    <select class="form-control" name="waktu_tempuh" id="waktu_tempuh"
                                        style="border-radius: 10px" data-width="100%" required>
                                        <option value="" disabled selected>Pilih Waktu Tempuh</option>
                                        @foreach ($waktu as $item)
                                            <option value="{{ $item }}"
                                                {{ old('waktu_tempuh') == $item ? 'selected' : '' }}>{{ $item }}
                                            </option>
                                        @endforeach
                                    </select>
                                    {{-- <input name="waktu_tempuh" class="form-control" id="waktu_tempuh" rows="4"
                                        placeholder="10-15 menit" required></input> --}}
                                </div>
                            </div>

                            <div class="row ">

                                <div class="form-group col-md-6 col-6  ">
                                    <label for="anak_ke">Anak Ke*</label>
                                    <input type="number" name="anak_ke" class="form-control" id="anak_ke"
                                        value="{{ old('anak_ke') }}" rows="4" placeholder="Anak Keberapa"
                                        required></input>
                                </div>
                                <div class="form-group col-md-6 col-6">
                                    <label for="jumlah_saudara">Jumlah Saudara Kandung*</label>
                                    <input type="number" name="jumlah_saudara" class="form-control" id="jumlah_saudara"
                                        value="{{ old('jumlah_saudara') }}" rows="4" placeholder="Jumlah Saudara"
                                        required></input>
                                </div>

                            </div>
                            <div class="row">

                                <div class="form-group col-6 ">
                                    <label for="tinggi_badan">Tinggi Badan (cm)*</label>
                                    <input type="number" name="tinggi_badan" class="form-control" id="tinggi_badan"
                                        value="{{ old('tinggi_badan') }}" rows="4" placeholder="150 cm"
                                        required></input>
                                </div>
                                <div class="form-group col-6 ">
                                    <label for="berat_badan">Berat Badan (kg)*</label>
                                    <input type="number" name="berat_badan" class="form-control" id="berat_badan"
                                        value="{{ old('berat_badan') }}" rows="4" placeholder="60 kg"
                                        required></input>
                                </div>
                            </div>
                            @php
                                $pendidikan_terakhir = [
                                    'Tidak Sekolah',
                                    'TK',
                                    'SD/MI',
                                    'SMP/MTs',
                                    'SMA/MA/SMK',

                                    'D1',
                                    'D2',
                                    'D3',
                                    'S1',
                                    'S2',
                                    'S3',
                                ];
                            @endphp

                            <div class="form-group row">
                                @php
                                    $kebutuhan_khusus = [
                                        'Tunanetra',
                                        'Tunarungu',
                                        'Tunagrahita',
                                        'Tunadaksa',
                                        'Tunalaras',
                                        'GPPH/ADHD',
                                        'Autisme',
                                        'Gangguan Ganda',
                                        'Lamban Belajar',
                                        'Kesulitan Belajar Khusus',
                                        'Gangguan kemampuan komunikasi',
                                        'Potensi Kecerdasan (Gifted)',
                                    ];
                                @endphp
                                <div class="col-6">

                                    <label for="kebutuhan_khusus" class="">Kebutuhan Khusus*</label>

                                    {{-- <label for="kebutuhan_khusus">Apakah anak memiliki kebutuhan khusus?</label> --}}
                                    <select class="form-control" name="kebutuhan_khusus" id="kebutuhan_khusus"
                                        style="border-radius: 10px" data-width="100%">
                                        {{-- <option value="" disabled selected >pilih </option> --}}
                                        <option value="tidak" {{ old('kebutuhan_khusus') == 'tidak' ? 'selected' : '' }}>
                                            TIDAK</option>
                                        <option value="ya" {{ old('kebutuhan_khusus') != 'tidak' ? 'selected' : '' }}>
                                            YA
                                        </option>
                                    </select>
                                </div>

                                <div id="select_kebutuhan" class="hidden col-6  ">
                                    {{-- <label for="kebutuhan_khusus" class=""></label> --}}
                                    <label for="kebutuhan_khusus">Pilih jenis kebutuhan khusus:</label>
                                    <select class="form-control" name="kebutuhan_khusus" id="kebutuhan_khusus"
                                        style="border-radius: 10px" data-width="100%">
                                        @foreach ($kebutuhan_khusus as $item)
                                            <option value="{{ $item }}"
                                                {{ old('kebutuhan_khusus') == $item ? 'selected' : '' }}>
                                                {{ $item }}</option>
                                        @endforeach
                                        {{-- <option value="Tunanetra">Tunanetra</option>
                                        <option value="Tunarungu">Tunarungu</option>
                                        <option value="Tunagrahita">Tunagrahita</option>
                                        <option value="Tunadaksa">Tunadaksa</option>
                                        <option value="Tunalaras">Tunalaras</option>
                                        <option value="GPPH/ADHD">GPPH/ADHD</option>
                                        <option value="Autisme">Autisme</option>
                                        <option value="Gangguan Ganda">Gangguan Ganda</option>
                                        <option value="Lamban Belajar">Lamban Belajar</option>
                                        <option value="Kesulitan Belajar Khusus">Kesulitan Belajar Khusus</option>
                                        <option value="Gangguan kemampuan komunikasi">Gangguan kemampuan komunikasi
                                        </option>
                                        <option value="Potensi Kecerdasan (Gifted)">Potensi Kecerdasan (Gifted)</option> --}}
                                        <option value="Lainnya"
                                            {{ old('kebutuhan_khusus') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                                    </select>
                                </div>

                                <script>
                                    document.addEventListener('DOMContentLoaded', function() {
                                        const kebutuhanKhususDropdown = document.getElementById('kebutuhan_khusus');
                                        const selectKebutuhanDiv = document.getElementById('select_kebutuhan');

                                        const kebutuhanKhususDropdownAyah = document.getElementById('kebutuhan_khusus_ayah');
                                        const selectKebutuhanDivAyah = document.getElementById('select_kebutuhan_ayah');


                                        const kebutuhanKhususDropdownIbu = document.getElementById('kebutuhan_khusus_ibu');
                                        const selectKebutuhanDivIbu = document.getElementById('select_kebutuhan_ibu');

                                        const kebutuhanKhususDropdownWali = document.getElementById('kebutuhan_khusus_wali');
                                        const selectKebutuhanDivWali = document.getElementById('select_kebutuhan_wali');

                                        kebutuhanKhususDropdown.addEventListener('change', function() {
                                            if (this.value === 'ya') {
                                                selectKebutuhanDiv.classList.remove('hidden');
                                            } else {
                                                selectKebutuhanDiv.classList.add('hidden');
                                            }
                                        });
                                        kebutuhanKhususDropdownAyah.addEventListener('change', function() {
                                            if (this.value === 'ya') {
                                                selectKebutuhanDivAyah.classList.remove('hidden');
                                            } else {
                                                selectKebutuhanDivAyah.classList.add('hidden');
                                            }
                                        });
                                        kebutuhanKhususDropdownIbu.addEventListener('change', function() {
                                            if (this.value === 'ya') {
                                                selectKebutuhanDivIbu.classList.remove('hidden');
                                            } else {
                                                selectKebutuhanDivIbu.classList.add('hidden');
                                            }
                                        });
                                        kebutuhanKhususDropdownWali.addEventListener('change', function() {
                                            if (this.value === 'ya') {
                                                selectKebutuhanDivWali.classList.remove('hidden');
                                            } else {
                                                selectKebutuhanDivWali.classList.add('hidden');
                                            }
                                        });
                                    });
                                </script>

                                <style>
                                    .hidden {
                                        display: none;
                                    }
                                </style>

                            </div>
                            <div class="form-group">
                                <label for="jalur">Jalur pendaftaran*</label>
                                <select class="form-control" name="jalur" style="border-radius: 10px"
                                    data-width="100%">
                                    <option value="" disabled selected>Pilih Jalur Pendaftaran</option>
                                    <option value="sdit" {{ old('jalur') == 'sdit' ? 'selected' : '' }}>SDIT</option>
                                    <option value="umum" {{ old('jalur') == 'umum' ? 'selected' : '' }}>Umum</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <br>

                    <div class="card">
                        <div class="card-body">
                            <div class="form-group">
                                <label for="no_kk">No. Kartu Keluarga (KK)*</label>
                                <input type="number" class="form-control" id="no_kk" name="no_kk"
                                    value="{{ old('no_kk') }}" placeholder="nomor kartu keluarga" required>
                            </div>
                            <label class="font-weight-bold mb-3">Data Ayah</label>
                            <div class="form-group">
                                <label for="nama_ayah">Nama Ayah*</label>
                                <input type="text" class="form-control" id="nama_ayah" name="nama_ayah"
                                    value="{{ old('nama_ayah') }}" placeholder="nama lengkap ayah sesuai ktp/kk"
                                    required>
                            </div>
                            {{-- yang di tambahkan --}}
                            {{-- <div class="form-group">
                                <label for="agama_ayah">Agama*</label>
                                <input type="text" class="form-control" id="agama_ayah" name="agama_ayah"
                                    placeholder="agama" required>
                            </div> --}}

                            @php
                                $agama = ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu', 'Lainnya'];
                            @endphp

                            <div class="form-group">
                                <label for="agama_ayah">Agama*</label>
                                <select class="form-control" name="agama_ayah" style="border-radius: 10px"
                                    data-width="100%">
                                    <option value="" disabled selected>Pilih Agama</option>
                                    @foreach ($agama as $item)
                                        <option value="{{ $item }}"
                                            {{ old('agama_ayah') == $item ? 'selected' : '' }}>
                                            {{ $item }}
                                        </option>
                                    @endforeach
                                    {{-- <option value="Islam">Islam</option>
                                    <option value="Kristen">Kristen</option>
                                    <option value="Katolik">Katolik</option>
                                    <option value="Hindu">Hindu</option>
                                    <option value="Buddha">Buddha</option>
                                    <option value="Konghucu">Konghucu</option>
                                    <option value="Lainnya">Lainnya</option> --}}
                                </select>
                            </div>


                            <div class="form-group row">
                                <div class="col-6">

                                    <label for="kebutuhan_khusus_ayah">Kebutuhan Khusus*</label>

                                    {{-- <label for="kebutuhan_khusus_ayah">Apakah ayah memiliki kebutuhan khusus?</label> --}}
                                    <select class="form-control" name="kebutuhan_khusus_ayah" id="kebutuhan_khusus_ayah"
                                        style="border-radius: 10px" data-width="100%">
                                        <option value="tidak"
                                            {{ old('kebutuhan_khusus_ayah') == 'tidak' ? 'selected' : '' }}>TIDAK</option>
                                        <option value="ya"
                                            {{ old('kebutuhan_khusus_ayah') != 'tidak' ? 'selected' : '' }}>YA</option>
                                    </select>
                                </div>

                                <div id="select_kebutuhan_ayah" class="hidden col-6">
                                    <label for="kebutuhan_khusus_ayah">Pilih jenis kebutuhan khusus:</label>
                                    <select class="form-control" name="kebutuhan_khusus_ayah" id="kebutuhan_khusus_ayah"
                                        style="border-radius: 10px" data-width="100%">
                                        @foreach ($kebutuhan_khusus as $item)
                                            <option value="{{ $item }}"
                                                {{ old('kebutuhan_khusus_ayah') == $item ? 'selected' : '' }}>
                                                {{ $item }}</option>
                                        @endforeach
                                        {{-- <option value="Tunanetra">Tunanetra</option>
                                        <option value="Tunarungu">Tunarungu</option>
                                        <option value="Tunagrahita">Tunagrahita</option>
                                        <option value="Tunadaksa">Tunadaksa</option>
                                        <option value="Tunalaras">Tunalaras</option>
                                        <option value="GPPH/ADHD">GPPH/ADHD</option>
                                        <option value="Autisme">Autisme</option>
                                        <option value="Gangguan Ganda">Gangguan Ganda</option>
                                        <option value="Lamban Belajar">Lamban Belajar</option>
                                        <option value="Kesulitan Belajar Khusus">Kesulitan Belajar Khusus</option>
                                        <option value="Gangguan kemampuan komunikasi">Gangguan kemampuan komunikasi
                                        </option>
                                        <option value="Potensi Kecerdasan (Gifted)">Potensi Kecerdasan (Gifted)</option> --}}
                                        <option value="Lainnya"
                                            {{ old('kebutuhan_khusus_ayah') == 'Lainnya' ? 'selected' : '' }}>Lainnya
                                        </option>
                                    </select>
                                </div>


                                <style>
                                    .hidden {
                                        display: none;
                                    }
                                </style>
                            </div>

                            <div class="row">
                                <div class="col-12 col-lg-6 col-md-6">
                                    <div class="form-group">
                                        <label for="pekerjaan_ayah">Pekerjaan Ayah*</label>
                                        <input type="text" class="form-control" id="pekerjaan_ayah"
                                            value="{{ old('pekerjaan_ayah') }}" name="pekerjaan_ayah"
                                            placeholder="pekerjaan ayah" required>
                                    </div>
                                </div>
                                <div class="col-12 col-lg-6 col-md-6">
                                    <div class="form-group">
                                        <label for="penghasilan_ayah">Penghasilan Ayah*</label>
                                        <input type="number" class="form-control" id="penghasilan_ayah"
                                            value="{{ old('penghasilan_ayah') }}" name="penghasilan_ayah"
                                            placeholder="penghasilan ayah">
                                    </div>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="pendidikan_terakhir_ayah">Pendidikan Terakhir*</label>



                                <select class="form-control" name="pendidikan_terakhir_ayah"
                                    id="pendidikan_terakhir_ayah" style="border-radius: 10px" data-width="100%">
                                    <option value="" disabled selected>Pilih Pendidikan</option>
                                    @foreach ($pendidikan_terakhir as $item)
                                        <option value="{{ $item }}"
                                            {{ old('pendidikan_terakhir_ayah') == $item ? 'selected' : '' }}>
                                            {{ $item }}</option>
                                    @endforeach
                                    {{-- <option value="tidak_sekolah">Tidak Sekolah</option>
                                    <option value="sd">SD</option>
                                    <option value="smp">SMP/Sederajat</option>
                                    <option value="sma">SMA/SMK/Sederajat</option>
                                    <option value="d1">D1</option>
                                    <option value="d2">D2</option>
                                    <option value="d3">D3</option>
                                    <option value="s1">D4/S1</option>
                                    <option value="s2">S2</option>
                                    <option value="s3">S3</option> --}}

                                </select>
                            </div>

                            <div class="form-group">
                                <label for="telepon_ayah">Telepon/WA Ayah (Aktif)*</label>
                                <input type="number" class="form-control" id="telepon_ayah" name="telepon_ayah"
                                    value="{{ old('telepon_ayah') }}" placeholder="0821 xxxx xxxx" required>
                            </div>
                        </div>
                    </div>
                    <br>

                    <div class="card">
                        <div class="card-body">
                            <label class="font-weight-bold mb-3">Data Ibu</label>
                            {{-- <div class="form-group">
                                <label for="no_kk">No. Kartu Keluarga (KK)*</label>
                                <input type="number" class="form-control" id="no_kk" name="no_kk"
                                    placeholder="nomor kartu keluarga" required>
                            </div> --}}

                            <div class="form-group">
                                <label for="nama_ibu">Nama Ibu*</label>
                                <input type="text" class="form-control" id="nama_ibu" name="nama_ibu"
                                    value="{{ old('nama_ibu') }}" placeholder="nama lengkap ayah sesuai ktp/kk" required>
                            </div>
                            {{-- yang di tambahkan --}}

                            <div class="form-group">
                                <label for="agama_ibu">Agama*</label>
                                <select class="form-control" name="agama_ibu" style="border-radius: 10px"
                                    data-width="100%">
                                    <option value="" disabled selected>Pilih Agama</option>
                                    @foreach ($agama as $item)
                                        <option value="{{ $item }}"
                                            {{ old('agama_ibu') == $item ? 'selected' : '' }}>
                                            {{ $item }}
                                        </option>
                                    @endforeach
                                    {{-- <option value="Islam">Islam</option>
                                    <option value="Kristen">Kristen</option>
                                    <option value="Katolik">Katolik</option>
                                    <option value="Hindu">Hindu</option>
                                    <option value="Buddha">Buddha</option>
                                    <option value="Konghucu">Konghucu</option>
                                    <option value="Lainnya">Lainnya</option> --}}
                                </select>
                            </div>


                            <div class="form-group row">
                                <div class="col-6">

                                    <label for="kebutuhan_khusus_ibu">Kebutuhan Khusus*</label>

                                    {{-- <label for="kebutuhan_khusus_ibu">Apakah ayah memiliki kebutuhan khusus?</label> --}}
                                    <select class="form-control" name="kebutuhan_khusus_ibu" id="kebutuhan_khusus_ibu"
                                        style="border-radius: 10px" data-width="100%">
                                        <option value="tidak"
                                            {{ old('kebutuhan_khusus_ibu') == 'tidak' ? 'selected' : '' }}>TIDAK</option>
                                        <option value="ya"
                                            {{ old('kebutuhan_khusus_ibu') != 'tidak' ? 'selected' : '' }}>YA</option>
                                    </select>
                                </div>

                                <div id="select_kebutuhan_ibu" class="hidden col-6">
                                    <label for="kebutuhan_khusus_ibu">Pilih jenis kebutuhan khusus:</label>
                                    <select class="form-control" name="kebutuhan_khusus_ibu" id="kebutuhan_khusus_ibu"
                                        style="border-radius: 10px" data-width="100%">

                                        @foreach ($kebutuhan_khusus as $item)
                                            <option value="{{ $item }}"
                                                {{ old('kebutuhan_khusus_ibu') == $item ? 'selected' : '' }}>
                                                {{ $item }}</option>
                                        @endforeach
                                        {{-- <option value="Tunanetra">Tunanetra</option>
                                        <option value="Tunarungu">Tunarungu</option>
                                        <option value="Tunagrahita">Tunagrahita</option>
                                        <option value="Tunadaksa">Tunadaksa</option>
                                        <option value="Tunalaras">Tunalaras</option>
                                        <option value="GPPH/ADHD">GPPH/ADHD</option>
                                        <option value="Autisme">Autisme</option>
                                        <option value="Gangguan Ganda">Gangguan Ganda</option>
                                        <option value="Lamban Belajar">Lamban Belajar</option>
                                        <option value="Kesulitan Belajar Khusus">Kesulitan Belajar Khusus</option>
                                        <option value="Gangguan kemampuan komunikasi">Gangguan kemampuan komunikasi
                                        </option>
                                        <option value="Potensi Kecerdasan (Gifted)">Potensi Kecerdasan (Gifted)</option> --}}
                                        <option value="Lainnya"
                                            {{ old('kebutuhan_khusus_ibu') == 'Lainnya' ? 'selected' : '' }}>Lainnya
                                        </option>
                                    </select>
                                </div>


                                <style>
                                    .hidden {
                                        display: none;
                                    }
                                </style>
                            </div>

                            <div class="row">
                                <div class="col-12 col-lg-6 col-md-6">
                                    <div class="form-group">
                                        <label for="pekerjaan_ibu">Pekerjaan Ibu*</label>
                                        <input type="text" class="form-control" id="pekerjaan_ibu"
                                            value="{{ old('pekerjaan_ibu') }}" name="pekerjaan_ibu"
                                            placeholder="pekerjaan ibu" required>
                                    </div>
                                </div>
                                <div class="col-12 col-lg-6 col-md-6">
                                    <div class="form-group">
                                        <label for="penghasilan_ibu">Penghasilan Ibu*</label>
                                        <input type="number" class="form-control" id="penghasilan_ibu"
                                            value="{{ old('penghasilan_ibu') }}" name="penghasilan_ibu"
                                            placeholder="penghasilan ibu" required>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="pendidikan_terakhir_ibu">Pendidikan Terakhir*</label>

                                <select class="form-control" name="pendidikan_terakhir_ibu" id="pendidikan_terakhir_ibu"
                                    style="border-radius: 10px" data-width="100%">
                                    <option value="" disabled selected>Pilih Pendidikan</option>
                                    @foreach ($pendidikan_terakhir as $item)
                                        <option value="{{ $item }}"
                                            {{ old('pendidikan_terakhir_ibu') == $item ? 'selected' : '' }}>
                                            {{ $item }}</option>
                                    @endforeach
                                    {{-- <option value="tidak_sekolah">Tidak Sekolah</option>
                                    <option value="sd">SD</option>
                                    <option value="smp">SMP/Sederajat</option>
                                    <option value="sma">SMA/SMK/Sederajat</option>
                                    <option value="d1">D1</option>
                                    <option value="d2">D2</option>
                                    <option value="d3">D3</option>
                                    <option value="s1">D4/S1</option>
                                    <option value="s2">S2</option>
                                    <option value="s3">S3</option> --}}

                                </select>
                            </div>

                            <div class="form-group">
                                <label for="telepon_ibu">Telepon/WA Ibu (Aktif)*</label>
                                <input type="number" class="form-control" id="telepon_ibu" name="telepon_ibu"
                                    value="{{ old('telepon_ibu') }}" placeholder="0821 xxxx xxxx" required>
                            </div>
                        </div>
                    </div>

                    {{-- wali --}}
                    <br>

                    <div class="card">
                        <div class="card-body">
                            <label class="font-weight-bold mb-3">Data wali <i>(optional)</i> </label>
                            {{-- <div class="form-group">
                                <label for="no_kk">No. Kartu Keluarga (KK)*</label>
                                <input type="number" class="form-control" id="no_kk" name="no_kk"
                                    placeholder="nomor kartu keluarga" >
                            </div> --}}

                            <div class="form-group">
                                <label for="nama_wali">Nama wali</label>
                                <input type="text" class="form-control" id="nama_wali" name="nama_wali"
                                    value="{{ old('nama_wali') }}" placeholder="nama lengkap ayah sesuai ktp/kk">
                            </div>
                            {{-- yang di tambahkan --}}


                            <div class="form-group">
                                <label for="agama_wali">Agama</label>
                                <select class="form-control" name="agama_wali" style="border-radius: 10px"
                                    data-width="100%">
                                    <option value="" disabled selected>Pilih Agama</option>
                                    @foreach ($agama as $item)
                                        <option value="{{ $item }}"
                                            {{ old('agama_wali') == $item ? 'selected' : '' }}>
                                            {{ $item }}
                                        </option>
                                    @endforeach
                                    {{-- <option value="Islam">Islam</option>
                                    <option value="Kristen">Kristen</option>
                                    <option value="Katolik">Katolik</option>
                                    <option value="Hindu">Hindu</option>
                                    <option value="Buddha">Buddha</option>
                                    <option value="Konghucu">Konghucu</option>
                                    <option value="Lainnya">Lainnya</option> --}}
                                </select>
                            </div>


                            <div class="form-group row">
                                <div class="col-6">

                                    <label for="kebutuhan_khusus_wali">Kebutuhan Khusus</label>

                                    {{-- <label for="kebutuhan_khusus_wali">Apakah ayah memiliki kebutuhan khusus?</label> --}}
                                    <select class="form-control" name="kebutuhan_khusus_wali" id="kebutuhan_khusus_wali"
                                        style="border-radius: 10px" data-width="100%">
                                        <option value="" disabled selected>Pilih Kebutuhan Khusus</option>
                                        <option value="tidak"
                                            {{ old('kebutuhan_khusus_wali') == 'tidak' ? 'selected' : '' }}>TIDAK</option>
                                        <option value="ya"
                                            {{ old('kebutuhan_khusus_wali') != 'tidak' ? 'selected' : '' }}>YA</option>
                                    </select>
                                </div>

                                <div id="select_kebutuhan_wali" class="hidden col-6">
                                    <label for="kebutuhan_khusus_wali">Pilih jenis kebutuhan khusus:</label>
                                    <select class="form-control" name="kebutuhan_khusus_wali" id="kebutuhan_khusus_wali"
                                        style="border-radius: 10px" data-width="100%">
                                        @foreach ($kebutuhan_khusus as $item)
                                            <option value="{{ $item }}"
                                                {{ old('kebutuhan_khusus_wali') == $item ? 'selected' : '' }}>
                                                {{ $item }}</option>
                                        @endforeach
                                        {{-- <option value="Tunanetra">Tunanetra</option>
                                        <option value="Tunarungu">Tunarungu</option>
                                        <option value="Tunagrahita">Tunagrahita</option>
                                        <option value="Tunadaksa">Tunadaksa</option>
                                        <option value="Tunalaras">Tunalaras</option>
                                        <option value="GPPH/ADHD">GPPH/ADHD</option>
                                        <option value="Autisme">Autisme</option>
                                        <option value="Gangguan Ganda">Gangguan Ganda</option>
                                        <option value="Lamban Belajar">Lamban Belajar</option>
                                        <option value="Kesulitan Belajar Khusus">Kesulitan Belajar Khusus</option>
                                        <option value="Gangguan kemampuan komunikasi">Gangguan kemampuan komunikasi
                                        </option>
                                        <option value="Potensi Kecerdasan (Gifted)">Potensi Kecerdasan (Gifted)</option> --}}
                                        <option value="Lainnya"
                                            {{ old('kebutuhan_khusus_wali') == 'Lainnya' ? 'selected' : '' }}>Lainnya
                                        </option>
                                    </select>
                                </div>


                                <style>
                                    .hidden {
                                        display: none;
                                    }
                                </style>
                            </div>

                            <div class="row">
                                <div class="col-12 col-lg-6 col-md-6">
                                    <div class="form-group">
                                        <label for="pekerjaan_wali">Pekerjaan wali</label>
                                        <input type="text" class="form-control" id="pekerjaan_wali"
                                            value="{{ old('pekerjaan_wali') }}" name="pekerjaan_wali"
                                            placeholder="pekerjaan wali">
                                    </div>
                                </div>
                                <div class="col-12 col-lg-6 col-md-6">
                                    <div class="form-group">
                                        <label for="penghasilan_wali">Penghasilan wali</label>
                                        <input type="number" class="form-control" id="penghasilan_wali"
                                            value="{{ old('penghasilan_wali') }}" name="penghasilan_wali"
                                            placeholder="penghasilan wali">
                                    </div>
                                </div>
                            </div>


                            <div class="form-group">
                                <label for="pendidikan_terakhir_wali">Pendidikan Terakhir</label>

                                <select class="form-control" name="pendidikan_terakhir_wali"
                                    id="pendidikan_terakhir_wali" style="border-radius: 10px" data-width="100%">
                                    <option value="" disabled selected>Pilih Pendidikan</option>
                                    @foreach ($pendidikan_terakhir as $item)
                                        <option value="{{ $item }}"
                                            {{ old('pendidikan_terakhir_wali') == $item ? 'selected' : '' }}>
                                            {{ $item }}</option>
                                    @endforeach
                                    {{-- <option value="tidak_sekolah">Tidak Sekolah</option>
                                    <option value="sd">SD</option>
                                    <option value="smp">SMP/Sederajat</option>
                                    <option value="sma">SMA/SMK/Sederajat</option>
                                    <option value="d1">D1</option>
                                    <option value="d2">D2</option>
                                    <option value="d3">D3</option>
                                    <option value="s1">D4/S1</option>
                                    <option value="s2">S2</option>
                                    <option value="s3">S3</option> --}}

                                </select>
                            </div>

                            <div class="form-group">
                                <label for="telepon_wali">Telepon/WA wali (Aktif)</label>
                                <input type="number" class="form-control" id="telepon_wali" name="telepon_wali"
                                    value="{{ old('telepon_wali') }}" placeholder="0821 xxxx xxxx">
                            </div>
                        </div>
                    </div>

                    <br>
                    <div class="card">
                        <div class="card-body">
                            <label class="font-weight-bold mb-3">Data Sekolah/Institusi</label>
                            <div class="form-group">
                                <label for="asal_sekolah">Nama asal sekolah SD/MI*</label>
                                <input type="text" class="form-control" id="asal_sekolah" name="asal_sekolah"
                                    value="{{ old('asal_sekolah') }}" placeholder="nama sekolah" required>
                            </div>
                            <div class="row">
                                <div class="col-12 col-lg-12 col-md-12">
                                    <div class="form-group">
                                        <label for="nisn">NISN*</label>
                                        <input type="number" class="form-control" id="nisn" name="nisn"
                                            value="{{ old('nisn') }}" placeholder="Nomor Induk Siswa Nasional"
                                            required>
                                    </div>
                                </div>
                                {{-- <div class="col-12 col-lg-6 col-md-6">
                                <div class="form-group">
                                    <label for="no_un">No. Peserta UN*</label>
                                    <input type="text" class="form-control" id="no_un" name="no_un" placeholder="Nomor ujian nasioanl di SMP/Mts" required>
                                </div>
                            </div> --}}
                            </div>
                        </div>
                    </div>
                    <br>
                    <div class="card">
                        <div class="card-body">
                            <label class="font-weight-bold mb-3">Prestasi yang pernah diraih <i>(optional)</i></label>
                            <div class="form-group">
                                <div for="piagam">Jika ada lebih dari 1 prestasi pisahkan dengan tandan koma (,)
                                </div>
                                <label for="jenis_prestasi">Jenis Prestasi</label>
                                <input type="text" class="form-control" id="jenis_prestasi" name="jenis_prestasi"
                                    value="{{ old('jenis_prestasi') }}" placeholder="Jenis Prestasi">
                            </div>
                            <div class="form-group">
                                <label for="tingkat_prestasi">Tingkat Prestasi</label>
                                <input type="text" class="form-control" id="tingkat_prestasi" name="tingkat_prestasi"
                                    value="{{ old('tingkat_prestasi') }}" placeholder="Tingkat Prestasi">
                            </div>
                            <div class="form-group">
                                <label for="nama_prestasi">Peringkat yang diraih</label>
                                <input type="text" class="form-control" id="nama_prestasi" name="nama_prestasi"
                                    value="{{ old('nama_prestasi') }}" placeholder="nama prestasi">
                            </div>
                            <div class="form-group">
                                <label for="tahun_prestasi">Tahun meraih prestasi</label>
                                <input type="number" class="form-control" id="tahun_prestasi" name="tahun_prestasi"
                                    value="{{ old('tahun_prestasi') }}" placeholder="Tahun meraih prestasi">
                            </div>
                            <div class="form-group">
                                <label for="Penyelenggaraan">Penyelenggaraan</label>
                                <input type="text" class="form-control" id="Penyelenggaraan" name="Penyelenggaraan"
                                    value="{{ old('Penyelenggaraan') }}" placeholder="penyeleanggaraan">
                            </div>
                            <br>
                            <label class="font-weight-bold mb-3">Bukti Piagam (.pdf .jpeg .jpg .png | max. 10 mb)</label>
                            <div class="form-group">
                                <label for="piagam">Jika ada lebih dari 1 piagam jadikan 1 pdf </label>
                                <input type="file" name="piagam" class="dropify" data-max-file-size="10M"
                                    data-allowed-file-extensions="pdf jpeg png jpg" data-default-file="PDF"
                                    value="{{ old('piagam') }}" data-height="140" />
                            </div>
                        </div>
                    </div>
                    <br>
                    {{-- <div class="card">
                        <div class="card-body">
                            <label class="font-weight-bold mb-3">Jalur Peminatan</label>
                            <div class="row">
                                <div class="col-12 col-lg-6 col-md-6">
                                    <div class="form-group">
                                        <label for="jurusan">Peminatan/Jurusan*</label>
                                        <select class="form-control" name="jurusan" style="border-radius: 10px"
                                            data-width="100%">
                                            <option value="Agama">Agama</option>
                                            <option value="IPS">IPS</option>
                                            <option value="MIPA">MIPA</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-12 col-lg-6 col-md-6">
                                    <div class="form-group">
                                        <label for="jalur">Jalur pendaftaran*</label>
                                        <select class="form-control" name="jalur" style="border-radius: 10px"
                                            data-width="100%">
                                            <option value="Undangan">Undangan</option>
                                            <option value="Regular">Regular</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> --}}
                    <br>
                    <div class="card">
                        <div class="card-body">
                            <label class="font-weight-bold mb-3">Berkas Pendaftaran</label>
                            {{-- <div class="form-group">
                                <label for="ijazah">Raport Sem. 1 s/d 5 (.pdf | max. 10 mb)*</label>
                                <input type="file" name="ijazah" class="dropify" data-max-file-size="10M"
                                    data-allowed-file-extensions="pdf" data-default-file="PDF" data-height="140" />
                            </div> --}}

                            {{-- yang di tambahkan --}}
                            <div class="row">

                                <div class="form-group col-lg-6   ">
                                    <label class="" for="bukti_pembayaran">Bukti Pembayaran*</label>

                                    <input type="file" name="bukti_pembayaran" class="dropify"
                                        data-max-file-size="10M" data-allowed-file-extensions="pdf jpeg png jpg"
                                        value="{{ old('bukti_pembayaran') }}" data-default-file="IMG" data-height="140"
                                        required />
                                    <label for="bukti_pembayaran">(.pdf .jpg .jpeg .png |
                                        max. 10
                                        mb)</label>
                                </div>

                                <div class="form-group col-lg-6 ">
                                    <label for="photo">Pas foto 3x4 menggunakan seragam SD latar merah*</label>
                                    <input type="file" name="photo" class="dropify" data-max-file-size="5M"
                                        data-allowed-file-extensions="jpeg png jpg tiff" data-default-file="IMG"
                                        value="{{ old('photo') }}" data-height="140" required />
                                    <label for="photo"> (.jpg .png .jpeg
                                        |
                                        max. 5 mb)</label>
                                </div>
                            </div>

                            <div class="row">

                                <div class="form-group col-lg-6   ">
                                    <label class="" for="file_kk">Kartu Keluarga (KK)*</label>

                                    <input type="file" name="file_kk" class="dropify" data-max-file-size="10M"
                                        data-allowed-file-extensions="pdf jpeg png jpg" data-default-file="PDF"
                                        value="{{ old('file_kk') }}" data-height="140" required />
                                    <label for="file_kk">(.pdf .jpg .jpeg .png |
                                        max. 10
                                        mb)</label>
                                </div>
                                <div class="form-group col-lg-6   ">
                                    <label class="" for="file_akta">Akta Kelahiran*</label>

                                    <input type="file" name="file_akta" class="dropify" data-max-file-size="10M"
                                        value="{{ old('file_akta') }}" data-allowed-file-extensions="pdf jpeg png jpg"
                                        data-default-file="PDF" data-height="140" required />
                                    <label for="file_akta">(.pdf .jpg .jpeg .png |
                                        max. 10
                                        mb)</label>
                                </div>

                            </div>

                            <div class="row">
                                <div class="form-group col-lg-6 ">
                                    <label for="file_ktp_ayah">KTP Ayah*</label>
                                    <input type="file" name="file_ktp_ayah" class="dropify" data-max-file-size="10M"
                                        data-allowed-file-extensions="jpeg png jpg tiff" data-default-file="IMG"
                                        value="{{ old('file_ktp_ayah') }}" data-height="140" required />
                                    <label for="file_ktp_ayah"> (.pdf .jpg .jpeg .png |
                                        max. 10
                                        mb)</label>
                                </div>

                                <div class="form-group col-lg-6">
                                    <label class="" for="file_ktp_ibu">KTP Ibu*</label>

                                    <input type="file" name="file_ktp_ibu" class="dropify" data-max-file-size="10M"
                                        data-allowed-file-extensions="pdf jpeg png jpg" data-default-file="PDF"
                                        value="{{ old('file_ktp_ibu') }}" data-height="140" required />
                                    <label for="file_ktp_ibu">(.pdf .jpg .jpeg .png |
                                        max. 10
                                        mb)</label>
                                </div>

                                <div class="form-group col-lg-6 ">
                                    <label for="file_ktp_wali">KTP Wali <i>(optional)</i></label>
                                    <input type="file" name="file_ktp_wali" class="dropify" data-max-file-size="10M"
                                        data-allowed-file-extensions="jpeg png jpg tiff" data-default-file="IMG"
                                        value="{{ old('file_ktp_wali') }}" data-height="140" />
                                    <label for="file_ktp_wali"> (.pdf .jpg .jpeg .png |
                                        max. 10
                                        mb)</label>
                                </div>
                            </div>




                        </div>
                    </div>
                    <br>
                    <label class="font-weight-bold mb-3">
                        Perhatian*
                    </label>
                    <br>
                    <label class="mb-2">
                        - Cek kembali data yang anda masukkan (Data yang sudah dikirm tidak bisa dirubah)
                    </label>
                    <label class="mb-2">
                        - Informasi lebih lanjut dapat dicek dibagian menu <a target="_blank"
                            href="{{ route('cek_status_pendaftaran') }}">Cek Status Pendaftaran</a> dengan memasukkan
                        nama
                        lengkap anda
                    </label>
                    <div class="mt-4 d-flex">
                        <button type="submit" title="Kirim data pendaftaran" id="submit_button"
                            onclick="send_form_regis()" class="btn btn-warning mr-2 mb-2 mb-md-0 text-white">
                            Kirim data pendaftaran
                        </button>
                        <div class="spinner-border text-warning" id="spinner" role="status">
                            <span class="visually-hidden"></span>
                        </div>
                    </div>
                </form>
            </div>
            {{-- <div class="col-12 col-lg-3 col-md-3">
            @include('includes.sidebar_user')
        </div> --}}
        </div>
    </div>
@endsection
