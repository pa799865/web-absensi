<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Aplikasi Absensi YME - Admin Absensi Detail</title>

    <!-- Custom fonts for this template-->
    <link href="../../../assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="../../../assets/css/sb-admin-2.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


</head>

<body class="bg-gradient-primary">

    
    
    <div class="container">

    <div class="row justify-content-center">

        <div class="col-xl-10 col-lg-12 col-md-9">

            <div class="card o-hidden border-0 shadow-lg my-5">
                <div class="card-body p-0">

                    <div class="row">
                        <div class="container">
                            <div class="p-5">

                                <div class="text-center mb-4">
                                    <h1 class="h4 text-gray-900">Detail Absensi Karyawan</h1>
                                    <hr>
                                </div>

                                {{-- IDENTITAS --}}
                                <p><strong>Nama:</strong> {{ $detail->karyawan->name }}</p>
                                <p><strong>Tanggal:</strong> 
                                    {{ \Carbon\Carbon::parse($detail->harian->tanggal)->format('d M Y') }}
                                </p>
                                <p><strong>Uang Makan:</strong> 
                                    @if ($detail->uang_makan)
                                        Rp {{ number_format($detail->uang_makan) }}
                                    @else
                                        -
                                    @endif
                                </p>

                                <hr>

                                {{-- DATA HADIR --}}
                                <h5 class="text-primary">Data Masuk</h5>

                                <p><strong>Jam Masuk:</strong> {{ $detail->jam_masuk ?? '-' }}</p>
                                <p><strong>Deskripsi Masuk:</strong> {{ $detail->deskripsi_masuk ?? '-' }}</p>

                                @if ($detail->bukti_masuk)
                                    <p><strong>Bukti Masuk:</strong></p>
                                    <img src="/{{ $detail->bukti_masuk }}" 
                                         class="img-thumbnail mb-3"
                                         style="max-width: 350px;">
                                @endif

                                <hr>

                                {{-- DATA PULANG --}}
                                <h5 class="text-primary">Data Pulang</h5>

                                <p><strong>Jam Pulang:</strong> {{ $detail->jam_pulang ?? '-' }}</p>
                                <p><strong>Deskripsi Pulang:</strong> {{ $detail->deskripsi_pulang ?? '-' }}</p>

                                @if ($detail->bukti_pulang)
                                    <p><strong>Bukti Pulang:</strong></p>
                                    <img src="../../../{{ $detail->bukti_pulang }}" 
                                         class="img-thumbnail mb-3"
                                         style="max-width: 350px;">
                                @endif


                                <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary mt-3">Kembali</a>

                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>

    </div>

</div>


    
    <!-- Bootstrap core JavaScript-->
    <script src="../../../assets/vendor/jquery/jquery.min.js"></script>
    <script src="../../../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="../../../assets/vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="../../../assets/js/sb-admin-2.min.js"></script>

</body>

</html>