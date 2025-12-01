<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Aplikasi Absensi YME - Admin Edit User</title>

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

        <!-- Outer Row -->
        <div class="row justify-content-center">

            <div class="col-xl-10 col-lg-12 col-md-9">

                <div class="card o-hidden border-0 shadow-lg my-5">
                    <div class="card-body p-0">
                        <!-- Nested Row within Card Body -->
                        <div class="row">
                            <div class="container">
                                <div class="p-5">
                                    <div class="text-center">
                                        <h1 class="h4 text-gray-900 mb-4">Disini Kamu Bisa Mengedit User!</h1>
                                    </div>
                                    <form class="user" method="post" action="{{ route('user.update', $user->id) }}" enctype="multipart/form-data">
                                        @csrf
                                        @method('PUT')
                                        <div class="form-group">
                                            <p>Edit Nama</p>
                                            <input type="text" class="form-control form-control-user" name="name" 
                                                 aria-describedby="emailHelp" value="{{ old('name', $user->name) }}"
                                                placeholder="Edit Nama...">
                                                @if (session('error'))
                                                    <p>{{ session('error') }}</p>
                                                @endif
                                        </div>
                                        <div class="form-group">
                                            <p>Edit Username</p>
                                            <input type="text" class="form-control form-control-user" name="username" 
                                                 aria-describedby="emailHelp" value="{{ old('username', $user->username) }}"
                                                placeholder="Edit Username...">
                                                @if (session('error'))
                                                    <p>{{ session('error') }}</p>
                                                @endif
                                        </div>
                                        <div class="form-group">
                                            <p>Edit Password (kosongkan jika tidak ingin ubah)</p>
                                            <input type="password" class="form-control form-control-user" name="password" 
                                                 aria-describedby="emailHelp"
                                                placeholder="Edit Password...">
                                                @if (session('error'))
                                                    <p>{{ session('error') }}</p>
                                                @endif
                                        </div>
                                        <div class="form-group">
                                            <p>Edit Foto Profile</p>
                                            <img src="{{ asset($user->img ?? 'assets/img/default.png') }}" alt="Foto" width="80" class="rounded mb-2"><br>
                                            <input type="file" name="img" 
                                                 aria-describedby="emailHelp"
                                                placeholder="Edit Password...">
                                                @if (session('error'))
                                                    <p>{{ session('error') }}</p>
                                                @endif
                                        </div>
                                        <div class="form-group">
                                            <label>Role</label>
                                            <br>
                                                <select name="role" class="btn btn-primary">
                                                    <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                                                    <option value="karyawan" {{ $user->role == 'karyawan' ? 'selected' : '' }}>Karyawan</option>
                                                </select>
                                                @if (session('error'))
                                                    <p>{{ session('error') }}</p>
                                                @endif
                                        </div>
                                        <button type="submit" class="btn btn-primary btn-user btn-block">
                                            Submit
                                        </button>
                                        <a href="{{ route('user.index') }}" class="btn btn-secondary">Kembali</a>
                                    </form>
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