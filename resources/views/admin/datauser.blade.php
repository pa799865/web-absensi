@extends('admin.layouts.layout')

@section('content')

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Data User</h1>
                        <!-- Dropdown No Arrow -->
                           
                                    
                                        <a href="{{ route('user.create') }}" class="btn btn-primary" type="button">
                                            Tambah Data User
                                        </a>
                    </div>
                    @if ($users->isEmpty())
            <h1>Belum ada user.</h1>
                    @else
                    <div class="card shadow mb-4">

    <div class="card-body">
                <div class="mb-5">
                        <div class="table-responsive">
                            <table class="table table-bordered text-center align-middle" id="dataTable-user" width="100%" cellspacing="0">
                                <thead class="table-secondary">
                                    <tr>
                                         <th>No</th>
                            <th>Foto</th>
                            <th>Nama</th>
                            <th>Username</th>
                            <th>Password (hash)</th>
                            <th>Role</th>
                            <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($users as $index => $user)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                <td>
                                    <img src="{{ asset($user->img ?? 'assets/img/default.png') }}" 
                                         alt="Foto {{ $user->name }}" 
                                         width="60" height="60" 
                                         class="rounded-circle border">
                                </td>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->username }}</td>
                                <td class="text-muted">{{ $user->password }}</td>
                                <td>
                                    <span class="badge {{ $user->role == 'admin' ? 'bg-success' : 'bg-primary' }}">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </td>
                                <td>
                                <a href="{{ route('user.edit', $user->id) }}" class="btn btn-warning btn-sm">Edit</a>

                                <form action="{{ route('user.destroy', $user->id) }}" method="POST" class="d-inline" 
                                      onsubmit="return confirm('Yakin ingin menghapus user ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        {{-- Inisialisasi DataTables + Export --}}
                        <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                $('#dataTable-user').DataTable({
                                    pageLength: 15,
                                    ordering: false,
                                    dom: 'Bfrtip',
                                    buttons: [
                                        {
                                            extend: 'excelHtml5',
                                            title: 'Table Data User',
                                            text: '<i class="fas fa-file-excel"></i> Export Excel',
                                            className: 'btn btn-success btn-sm'
                                        },
                                        {
                                            extend: 'pdfHtml5',
                                            title: 'Table Data User',
                                            text: '<i class="fas fa-file-pdf"></i> Export PDF',
                                            className: 'btn btn-danger btn-sm'
                                        },
                                        {
                                            extend: 'print',
                                            text: '<i class="fas fa-print"></i> Print',
                                            className: 'btn btn-secondary btn-sm'
                                        }
                                    ],
                                    language: {
                                        lengthMenu: "Tampilkan _MENU_ data per halaman",
                                        zeroRecords: "Tidak ada data ditemukan",
                                        info: "Menampilkan halaman _PAGE_ dari _PAGES_",
                                        infoEmpty: "Tidak ada data",
                                        infoFiltered: "(difilter dari total _MAX_ data)"
                                    }
                                });
                            });
                        </script>
                </div>
    </div>
</div>


                    @endif
                </div>
                <!-- /.container-fluid -->
@endsection