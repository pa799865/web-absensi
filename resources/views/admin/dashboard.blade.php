@extends('admin.layouts.layout')

@section('content')

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
                        <!-- Dropdown No Arrow -->
                           
                                    
                                        <a href="{{ route('create.table.index') }}" class="btn btn-primary" type="button">
                                            Buat Tabel Absensi
                                        </a>
                    </div>
                    @if ($dataBulanan->isEmpty())
            <h1>Belum ada tabel absensi yang dibuat.</h1>
                    @else
                    <div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">Rekap Absensi Bulanan</h6>
    </div>

    <div class="card-body">
        @if ($dataBulanan->isEmpty())
            <div class="alert alert-info text-center">
                Belum ada tabel absensi yang dibuat.
            </div>
        @else
            @foreach ($dataBulanan as $bulan)
                <div class="mb-5">
                    <h5 class="mb-3 text-dark">
                        <i class="fas fa-calendar-alt me-1"></i>
                        {{ DateTime::createFromFormat('!m', $bulan->bulan)->format('F') }} {{ $bulan->tahun }}
                    </h5>

                    @if ($bulan->harian->isEmpty())
                        <div class="alert alert-warning text-center">
                            Belum ada data harian untuk bulan ini.
                        </div>
                    @else
                        <div class="table-responsive">
    <table class="table table-bordered text-center align-middle" id="dataTable-{{ $bulan->id }}" width="100%" cellspacing="0">
        <thead class="table-secondary">
            <tr>
                <th style="width: 150px;">Tanggal</th>
                @foreach ($karyawan as $k)
                    <th>{{ $k->name }}</th>
                @endforeach
            </tr>
        </thead>

        <tbody>
        @foreach ($bulan->harian as $hari)
            @php
                $carbonDate = \Carbon\Carbon::parse($hari->tanggal);
                $isSunday = $carbonDate->isSunday();
            @endphp

            <tr>
                {{-- Kolom tanggal --}}
                <td>
                    {{ $carbonDate->format('d M Y') }}
                    @if ($isSunday)
                        <br><span class="badge bg-danger">Minggu</span>
                    @endif
                </td>

                {{-- Kolom tiap karyawan --}}
                @foreach ($karyawan as $k)
                    <td>
                        @if ($isSunday)
                            <span class="text-danger fw-bold">LIBUR</span>
                        @else
                            @php
                                $detail = $hari->detail->where('karyawan_id', $k->id)->first();
                            @endphp

                            {{-- CELL IN --}}
                            <div>
                                <strong>Masuk:</strong>
                                @if ($detail && $detail->jam_masuk)
                                    <a href="{{ route('admin.absen.detail', $detail->id) }}" class="text-primary fw-bold">
                                        {{ $detail->jam_masuk }}
                                    </a>
                                @else
                                    -
                                @endif
                            </div>

                            {{-- CELL OUT --}}
                            <div>
                                <strong>Pulang:</strong>
                                @if ($detail && $detail->jam_pulang)
                                    <a href="{{ route('admin.absen.detail', $detail->id) }}" class="text-primary fw-bold">
                                        {{ $detail->jam_pulang }}
                                    </a>
                                @else
                                    -
                                @endif
                            </div>

                            {{-- CELL KETERANGAN --}}
<div>
    <strong>Ket:</strong>

    @if ($detail)

        {{-- Jika sakit → tombol ke halaman detail sakit --}}
        @if ($detail->keterangan === 'Sakit')
            <a href="{{ route('admin.absen.detail.sakit', $detail->id) }}"
               class="btn btn-danger btn-sm">
               Sakit
            </a>

        {{-- Jika izin → tombol ke detail izin --}}
        @elseif ($detail->keterangan === 'Izin')
            <a href="{{ route('admin.absen.izin.detail', $detail->id) }}"
               class="btn btn-warning btn-sm">
               Izin
            </a>

        {{-- Jika hadir → tombol detail hadir/pulang --}}
        @elseif ($detail->keterangan === 'Hadir')
            <a href="{{ route('admin.absen.detail', $detail->id) }}"
               class="btn btn-primary btn-sm">
               Hadir
            </a>

        @else
            {{ $detail->keterangan }}
        @endif

    @else
        -
    @endif
</div>



                        @endif
                    </td>
                @endforeach
            </tr>
        @endforeach
        </tbody>
    </table>

    {{-- Tombol delete --}}
    <form action="{{ route('absensi.destroy', $bulan->id) }}" method="POST"
          onsubmit="return confirm('Yakin ingin menghapus tabel bulan ini? Semua data di dalamnya akan hilang!')">

        @csrf
        @method('DELETE')

        <button type="submit" class="btn btn-danger btn-sm mt-2">
            <i class="fas fa-trash-alt"></i> Hapus
        </button>
    </form>
</div>


                        {{-- Inisialisasi DataTables + Export --}}
                        <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                $('#dataTable-{{ $bulan->id }}').DataTable({
                                    pageLength: 15,
                                    ordering: false,
                                    dom: 'Bfrtip',
                                    buttons: [
                                        {
                                            extend: 'excelHtml5',
                                            title: 'Rekap Absensi - {{ DateTime::createFromFormat('!m', $bulan->bulan)->format('F') }} {{ $bulan->tahun }}',
                                            text: '<i class="fas fa-file-excel"></i> Export Excel',
                                            className: 'btn btn-success btn-sm'
                                        },
                                        {
                                            extend: 'pdfHtml5',
                                            title: 'Rekap Absensi - {{ DateTime::createFromFormat('!m', $bulan->bulan)->format('F') }} {{ $bulan->tahun }}',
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
                    @endif
                </div>
            @endforeach
        @endif
    </div>
</div>


                    @endif
                </div>
                <!-- /.container-fluid -->
@endsection