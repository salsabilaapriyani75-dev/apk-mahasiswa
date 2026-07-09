<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Informasi Mahasiswa</title>
    
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/fontawesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap4.min.css">
    
    <style>
        body {
            background-color: #f4f7f6;
            font-family: 'Inter', sans-serif;
            color: #333;
        }
        .navbar-custom {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .main-container {
            margin-top: 40px;
            margin-bottom: 40px;
        }
        .page-header-box {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            margin-bottom: 30px;
        }
        .card-custom {
            background: #fff;
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.05);
            padding: 25px;
        }
        .table-custom thead {
            background-color: #f8f9fa;
            color: #495057;
        }
        .avatar-img {
            object-fit: cover;
            border-radius: 50%;
            border: 2px solid #e9ecef;
            transition: transform 0.2s;
        }
        .avatar-img:hover {
            transform: scale(1.1);
        }
        .modal-header-custom {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            color: #fff;
        }
        .img-detail-border {
            object-fit: cover;
            border-radius: 50%;
            border: 4px solid #fff;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-dark navbar-custom">
        <div class="container">
            <a class="navbar-brand font-weight-bold" href="#">
                <i class="fas fa-university mr-2"></i> Portal Mahasiswa
            </a>
            <span class="navbar-text text-white-50 d-none d-sm-inline">
                Akses Publik Tanpa Login
            </span>
        </div>
    </nav>

    <div class="container main-container">
        
        <div class="page-header-box">
            <div class="row align-items-center">
                <div class="col-md-12">
                    <h4 class="text-primary font-weight-bold mb-1">Dashboard Informasi Mahasiswa</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb bg-transparent p-0 mb-0">
                            <li class="breadcrumb-item"><a href="#">Beranda</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Data Mahasiswa</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>

        <div class="card-custom">
            <div class="mb-4">
                <h5 class="text-dark font-weight-bold">Daftar Seluruh Mahasiswa</h5>
                <p class="text-muted small">Gunakan kolom pencarian di sebelah kanan untuk mempercepat pencarian data mahasiswa.</p>
            </div>
            
            <div class="table-responsive">
                <table id="tabelPublik" class="table table-hover table-custom nowrap w-100">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th>Gambar</th>
                            <th>NIM</th>
                            <th>Nama Lengkap</th>
                            <th>Jenis Kelamin</th>
                            <th>Jurusan</th>
                            <th>Prodi</th>
                            <th width="10%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($mahasiswa as $index => $data)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                @if($data->foto)
                                    <img src="{{ asset('storage/' . $data->foto) }}" alt="Foto Mahasiswa" class="avatar-img" width="50" height="50">
                                @else
                                    <div class="bg-light text-center d-flex align-items-center justify-content-center" style="width:50px; height:50px; border-radius:50%;">
                                        <i class="fas fa-user text-secondary"></i>
                                    </div>
                                @endif
                            </td>
                            <td class="font-weight-bold text-secondary">{{ $data->nim }}</td>
                            <td>{{ $data->nama_lengkap }}</td>
                            <td>
                                <span class="badge {{ $data->jenis_kelamin == 'Laki-laki' ? 'badge-blue text-primary' : 'badge-pink text-danger' }} p-2" style="background: rgba(0,0,0,0.03)">
                                    {{ $data->jenis_kelamin }}
                                </span>
                            </td>
                            <td>{{ $data->jurusan->nama_jurusan ?? '-' }}</td>
                            <td>{{ $data->prodi->nama_prodi ?? '-' }}</td>
                            <td>
                                <button type="button" class="btn btn-primary btn-sm rounded-pill px-3" data-toggle="modal" data-target="#detailModal" onclick="tampilDetail('{{ $data->id }}')">
                                    <i class="fa fa-eye mr-1"></i> Detail
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal fade" id="detailModal" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content border-0" style="border-radius: 12px; overflow: hidden;">
                <div class="modal-header modal-header-custom">
                    <h5 class="modal-title font-weight-bold">
                        <i class="fas fa-info-circle mr-2"></i>Detail Informasi Mahasiswa
                    </h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body p-4">
                    <div class="text-center mb-4">
                        <img id="detailFoto" src="" width="130" height="130" class="img-detail-border">
                    </div>
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered mb-0">
                            <tr>
                                <th width="35%" class="bg-light font-weight-bold text-secondary">NIM</th>
                                <td id="detailNim" class="font-weight-bold"></td>
                            </tr>
                            <tr>
                                <th class="bg-light font-weight-bold text-secondary">Nama Lengkap</th>
                                <td id="detailNama"></td>
                            </tr>
                            <tr>
                                <th class="bg-light font-weight-bold text-secondary">Jenis Kelamin</th>
                                <td id="detailJK"></td>
                            </tr>
                            <tr>
                                <th class="bg-light font-weight-bold text-secondary">Tempat Lahir</th>
                                <td id="detailTempat"></td>
                            </tr>
                            <tr>
                                <th class="bg-light font-weight-bold text-secondary">Tanggal Lahir</th>
                                <td id="detailTgl"></td>
                            </tr>
                            <tr>
                                <th class="bg-light font-weight-bold text-secondary">Alamat</th>
                                <td id="detailAlamat"></td>
                            </tr>
                            <tr>
                                <th class="bg-light font-weight-bold text-secondary">Email</th>
                                <td id="detailEmail"></td>
                            </tr>
                            <tr>
                                <th class="bg-light font-weight-bold text-secondary">No HP</th>
                                <td id="detailHp"></td>
                            </tr>
                            <tr>
                                <th class="bg-light font-weight-bold text-secondary">Jurusan</th>
                                <td id="detailJurusan"></td>
                            </tr>
                            <tr>
                                <th class="bg-light font-weight-bold text-secondary">Prodi</th>
                                <td id="detailProdi"></td>
                            </tr>
                        </table>
                    </div>
                </div>
                <div class="modal-footer bg-light border-0">
                    <button type="button" class="btn btn-secondary px-4 rounded-pill" data-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap4.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap4.min.js"></script>

    <script>
        // Inisialisasi DataTables
        $(document).ready(function() {
            $('#tabelPublik').DataTable({
                responsive: true,
                language: {
                    search: "Cari Data:",
                    lengthMenu: "Tampilkan _MENU_ data",
                    info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ mahasiswa",
                    infoEmpty: "Data tidak ditemukan",
                    zeroRecords: "Mahasiswa tidak ditemukan",
                    paginate: {
                        next: "Berikutnya",
                        previous: "Sebelumnya"
                    }
                }
            });
        });

        // AJAX Fetch Detail Mahasiswa
        function tampilDetail(id) {
            console.log("Mengambil data publik ID:", id);
            
            // Set status loading awal
            document.getElementById('detailNim').innerText = 'Loading...';
            document.getElementById('detailNama').innerText = 'Loading...';
            document.getElementById('detailJK').innerText = 'Loading...';
            document.getElementById('detailTempat').innerText = 'Loading...';
            document.getElementById('detailTgl').innerText = 'Loading...';
            document.getElementById('detailAlamat').innerText = 'Loading...';
            document.getElementById('detailEmail').innerText = 'Loading...';
            document.getElementById('detailHp').innerText = 'Loading...';
            document.getElementById('detailJurusan').innerText = 'Loading...';
            document.getElementById('detailProdi').innerText = 'Loading...';
            document.getElementById('detailFoto').src = '';
            
            fetch("{{ url('/mahasiswa') }}/" + id, {
                method: "GET",
                headers: {
                    "X-Requested-With": "XMLHttpRequest",
                    "Content-Type": "application/json"
                }
            })
            .then(response => {
                if (!response.ok) throw new Error('Gagal merespon dari server.');
                return response.json();
            })
            .then(res => {
                document.getElementById('detailNim').innerText = res.nim || '-';
                document.getElementById('detailNama').innerText = res.nama_lengkap || '';
                document.getElementById('detailJK').innerText = res.jenis_kelamin || '-';
                document.getElementById('detailTempat').innerText = res.tempat_lahir || '';
                document.getElementById('detailTgl').innerText = res.tgl_lahir || '-';
                document.getElementById('detailAlamat').innerText = res.alamat || '-';
                document.getElementById('detailEmail').innerText = res.email || '-';
                document.getElementById('detailHp').innerText = res.no_hp || '-';
                document.getElementById('detailJurusan').innerText = res.jurusan ? res.jurusan.nama_jurusan : '-';
                document.getElementById('detailProdi').innerText = res.prodi ? res.prodi.nama_prodi : '-';
                
                if (res.foto) {
                    document.getElementById('detailFoto').src = "{{ asset('storage') }}/" + res.foto;
                } else {
                    document.getElementById('detailFoto').src = "https://via.placeholder.com/150?text=No+Image";
                }
            })
            .catch(error => {
                console.error(error);
                alert('Gagal mengambil detail data mahasiswa.');
            });
        }
    </script>
</body>
</html>