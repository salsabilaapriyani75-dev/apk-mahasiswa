@extends('layouts.admin')

@section('content')
<div class="card-box pd-20 height-100-p mb-30">
    <div class="row align-items-center">
        <div class="col-md-4">
            <img src="{{ url('asset/vendors/images/banner-img.png') }}" alt="Banner">
        </div>
        <div class="col-md-8">
            <h4 class="font-20 weight-500 mb-10 text-capitalize">
                Welcome back 
                <div class="weight-600 font-30 text-blue">{{ Auth::user()->name }}!</div>
            </h4>
            <p class="font-18 max-width-600">
                Aplikasi Data Mahasiswa adalah sistem berbasis web menggunakan Laravel untuk mengelola data mahasiswa seperti NIM, biodata, jurusan, dan prodi, dilengkapi dashboard dan grafik statistik agar informasi tersaji cepat dan mudah dipahami.
            </p>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-xl-4 col-lg-4 col-md-6 mb-30">
        <div class="card-box height-100-p pd-20" style="border-left: 5px solid #1b00ff;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-secondary weight-600 font-14 text-uppercase">Jumlah Mahasiswa</div>
                    <div class="weight-700 font-30 text-dark mt-1">{{ $jumlahMahasiswa }}</div>
                </div>
                <div class="p-3 bg-light-blue rounded text-blue">
                    <i class="fas fa-users" style="font-size: 30px;"></i>
                </div>
            </div>
            <div class="font-12 text-muted mt-3">
                <i class="fas fa-info-circle mr-1"></i> Terdaftar aktif di sistem
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-lg-4 col-md-6 mb-30">
        <div class="card-box height-100-p pd-20" style="border-left: 5px solid #28a745;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-secondary weight-600 font-14 text-uppercase">Jumlah Jurusan</div>
                    <div class="weight-700 font-30 text-dark mt-1">{{ $jumlahJurusan }}</div>
                </div>
                <div class="p-3 bg-light-success rounded text-success">
                    <i class="fas fa-graduation-cap" style="font-size: 30px;"></i>
                </div>
            </div>
            <div class="font-12 text-muted mt-3">
                <i class="fas fa-info-circle mr-1"></i> Fakultas / rumpun pendidikan
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-lg-4 col-md-6 mb-30">
        <div class="card-box height-100-p pd-20" style="border-left: 5px solid #ffc107;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-secondary weight-600 font-14 text-uppercase">Jumlah Prodi</div>
                    <div class="weight-700 font-30 text-dark mt-1">{{ $jumlahProdi }}</div>
                </div>
                <div class="p-3 bg-light-warning rounded text-warning">
                    <i class="fas fa-book" style="font-size: 30px;"></i>
                </div>
            </div>
            <div class="font-12 text-muted mt-3">
                <i class="fas fa-info-circle mr-1"></i> Program studi spesifik
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-xl-12 mb-30">
        <div class="card-box height-100-p pd-20">
            <h2 class="h4 mb-20">Grafik Jumlah Mahasiswa Per Jurusan</h2>
            <div id="chartJurusan"></div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    var labelJurusan = {!! json_encode($labelJurusan) !!};
    var totalMahasiswa = {!! json_encode($totalMahasiswaPerJurusan) !!};

    var options = {
        series: [{
            name: 'Jumlah Mahasiswa',
            data: totalMahasiswa
        }],
        chart: {
            type: 'bar',
            height: 350,
            toolbar: {
                show: false
            }
        },
        plotOptions: {
            bar: {
                horizontal: false,
                columnWidth: '45%',
                borderRadius: 5
            },
        },
        dataLabels: {
            enabled: true
        },
        colors: ['#1e3c72'],
        xaxis: {
            categories: labelJurusan,
            labels: {
                style: {
                    colors: '#6c757d',
                    fontSize: '12px'
                }
            }
        },
        yaxis: {
            title: {
                text: 'Orang (Mahasiswa)'
            }
        },
        fill: {
            opacity: 1
        },
        tooltip: {
            y: {
                formatter: function (val) {
                    return val + " Mahasiswa"
                }
            }
        }
    };

    var chart = new ApexCharts(document.querySelector("#chartJurusan"), options);
    chart.render();
});
</script>
@endsection