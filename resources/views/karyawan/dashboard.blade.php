@extends('karyawan.layouts.layout')

@section('content')

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <!-- Page Heading -->
                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">Dashboard</h1>
                        <!-- Dropdown No Arrow -->
                    </div>
                    @if ($dataBulanan->isEmpty())
            <h1>Belum ada tabel absensi yang dibuat.</h1>
                    @else
                    <div class="card shadow mb-4">
    <div class="card-header py-3 d-flex justify-content-between align-items-center">
        <h6 class="m-0 font-weight-bold text-primary">Table Absensi Karyawan</h6>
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
                          <table class="table table-bordered text-center align-middle">
    <thead class="table-warning"> 
        <tr>
            <th rowspan="2">TGL</th>

            @foreach ($karyawan as $k)
                <th colspan="4" class="text-uppercase">{{ $k->name }}</th>
            @endforeach
        </tr>

        <tr>
            @foreach ($karyawan as $k)
                <th>IN</th>
                <th>OUT</th>
                <th>KET</th>
                <th>UM</th>
            @endforeach
        </tr>
    </thead>

    <tbody>
        @foreach ($bulan->harian as $hari)
            @php
                $carbon = \Carbon\Carbon::parse($hari->tanggal);
                $isSunday = $carbon->isSunday();
            @endphp

            {{-- BARIS UNTUK MINGGU --}}
            @if ($isSunday)
                <tr class="bg-success text-white fw-bold">
                    <td>{{ $carbon->format('d') }}</td>
                    <td colspan="{{ count($karyawan) * 4 }}" class="text-center">
                        MINGGU
                    </td>
                </tr>

            @else
                <tr>
                    {{-- TGL --}}
                    <td>{{ $carbon->format('d') }}</td>

                    {{-- LOOP TIAP KARYAWAN --}}
                    @foreach ($karyawan as $k)
                        @php
                            $detail = $hari->detail->where('karyawan_id', $k->id)->first();

                            $isSelf = session('user')->id == $k->id;

                            $status = strtolower($detail->keterangan ?? '');
                            $isIzinOrSakit = in_array($status, ['izin','sakit']);
                        @endphp
                        {{--   KOLOM IN                --}}
                        <td>
                            {{-- Jika izin atau sakit -> kosong --}}
                            @if ($isIzinOrSakit)
                                -
                            @else
                                {{-- Jika milik sendiri --}}
                                @if ($isSelf)
                                    {{-- Belum absen masuk --}}
                                    @if (!$detail || !$detail->jam_masuk)
                                        <a href="{{ route('karyawan.hadir.form', $detail->id) }}"
                                           class="btn btn-success btn-sm">Hadir</a>
                                    @else
                                        {{ $detail->jam_masuk }}
                                    @endif
                                @else
                                    {{ $detail->jam_masuk ?? '-' }}
                                @endif
                            @endif
                        </td>
                        {{--   KOLOM OUT               --}}
                        <td>
                            {{-- Jika izin/sakit langsung "-" --}}
                            @if ($isIzinOrSakit)
                                -
                            @else
                                @if ($isSelf)
                                    @if ($detail && $detail->jam_masuk && !$detail->jam_pulang)
                                        <a href="{{ route('karyawan.pulang.form', $detail->id) }}"
                                           class="btn btn-primary btn-sm">Isi</a>
                                    @else
                                        {{ $detail->jam_pulang ?? '-' }}
                                    @endif
                                @else
                                    {{ $detail->jam_pulang ?? '-' }}
                                @endif
                            @endif
                        </td>
                       {{-- KET --}}
<td>
    {{-- Karyawan sendiri --}}
    @if ($isSelf)

        {{-- Jika BELUM izin/sakit dan BELUM absen masuk --}}
        @if (!$detail || (!$detail->jam_masuk && !$detail->keterangan))
            <a href="{{ route('karyawan.izin.form', $detail->id) }}"
               class="btn btn-warning btn-sm mb-1">Izin</a>
            <a href="{{ route('karyawan.sakit.form', $detail->id) }}"
               class="btn btn-danger btn-sm">Sakit</a>

        {{-- Jika SUDAH izin atau sakit -> tampil teks biasa --}}
        @elseif (in_array(strtolower($detail->keterangan), ['izin', 'sakit']))
            {{ $detail->keterangan }}

        {{-- Jika hadir --}}
        @else
            {{ $detail->keterangan ?? '-' }}
        @endif

    {{-- Karyawan lain --}}
    @else
        {{ $detail->keterangan ?? '-' }}
    @endif
</td>
                        {{--   KOLOM UANG MAKAN        --}}
                        <td>
                            @if ($detail && $detail->uang_makan)
                                Rp {{ number_format($detail->uang_makan) }}
                            @else
                                -
                            @endif
                        </td>

                    @endforeach
                </tr>
            @endif
        @endforeach
    </tbody>
</table>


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