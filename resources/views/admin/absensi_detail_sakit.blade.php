<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Aplikasi Absensi YME - Admin Absensi Detail Sakit</title>

    <!-- Custom fonts for this template-->
    <link href="../../../../assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <!-- Custom styles for this template-->
    <link href="../../../../assets/css/sb-admin-2.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>


</head>

<body class="bg-gradient-primary">

    
    
    <div class="container mt-4">

    <div class="card shadow">
        <div class="card-header bg-danger text-white">
            <h5 class="mb-0">Detail Sakit: {{ $detail->karyawan->name }}</h5>
        </div>

        <div class="card-body">

            <p><strong>Tanggal:</strong> {{ $detail->harian->tanggal }}</p>

            <p><strong>Keterangan:</strong> {{ $detail->keterangan }}</p>

            <p><strong>Deskripsi Sakit:</strong> {{ $detail->deskripsi_sakit ?? '-' }}</p>

            @if ($detail->bukti_sakit)
                <p><strong>Bukti Sakit:</strong></p>
                <img src="/{{ $detail->bukti_sakit }}" width="300" class="img-thumbnail mb-3">
            @endif

            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Kembali</a>

        </div>
    </div>

</div>


    
    <!-- Bootstrap core JavaScript-->
    <script src="../../../../assets/vendor/jquery/jquery.min.js"></script>
    <script src="../../../../assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

    <!-- Core plugin JavaScript-->
    <script src="../../../../assets/vendor/jquery-easing/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="../../../../assets/js/sb-admin-2.min.js"></script>

</body>

</html>