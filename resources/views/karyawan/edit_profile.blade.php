@extends('karyawan.layouts.layout')

@section('content')

                <!-- Begin Page Content -->
                <div class="container">
    <div class="col-md-6 mx-auto">

        <div class="card shadow mt-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Edit Profil</h5>
            </div>

            <div class="card-body">

                <form action="{{ route('karyawan.profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    {{-- FOTO --}}
                    <div class="text-center mb-3">
                        <img src="/{{ $user->img }}" class="rounded-circle" width="120">
                    </div>

                    <div class="form-group">
                        <label>Ganti Foto Profil</label>
                        <input type="file" name="img" class="form-control">
                    </div>

                    {{-- NAMA (readonly) --}}
                    <div class="form-group mt-3">
                        <label>Nama</label>
                        <input type="text" class="form-control" value="{{ $user->name }}" readonly>
                    </div>

                    {{-- USERNAME (readonly) --}}
                    <div class="form-group mt-3">
                        <label>Username</label>
                        <input type="text" class="form-control" value="{{ $user->username }}" readonly>
                    </div>

                    {{-- PASSWORD --}}
                    <div class="form-group mt-3">
                        <label>Password Baru</label>
                        <input type="password" name="password" class="form-control" placeholder="Kosongkan jika tidak ingin diganti">
                    </div>

                    <button type="submit" class="btn btn-primary mt-4 w-100">
                        Simpan Perubahan
                    </button>
                </form>

            </div>
        </div>

    </div>
</div>
                <!-- /.container-fluid -->
@endsection