@extends('layouts.admin')

@section('content')
<div class="min-height-200px">
    <div class="page-header">
        <div class="row">
            <div class="col-md-6 col-sm-12">
                <div class="title">
                    <h4>Data Mahasiswa </h4>
                </div>
                <nav aria-label="breadcrumb" role="navigation">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page">DataTable</li>
                    </ol>
                </nav>
            </div>
            <div class="col-md-6 col-sm-12 text-right">
                <div class="dropdown">
                    <a class="btn btn-primary dropdown-toggle" href="{{url('admin/mahasiswa/create')}}">
                        Tambah Data Mahasiswa
                    <div class="dropdown-menu dropdown-menu-right">
                        <a class="dropdown-item" href="#">Export List</a>
                        <a class="dropdown-item" href="#">Policies</a>
                        <a class="dropdown-item" href="#">View Assets</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Export Datatable start -->
    <div class="card-box mb-30">
        <div class="pd-20">
            <h4 class="text-blue h4">Data Table with Export Buttons</h4>
        </div>
        <div class="pb-20">
            <table class="table hover multiple-select-row data-table-export nowrap">
                <thead>
                    <tr>
                        <th class="table-plus datatable-nosort">No</th>
                        <th>Gambar</th>
                        <th>NIM</th>
                        <th>Nama Lengkap</th>
                        <th>Jenis Kelamin</th>
                        <th>Jurusan</th>
                        <th>Prodi</th>
                        <th>Aksi</th>

                    </tr>
                </thead>
                <tbody>
                    @foreach($mahasiswa as $index => $data)
                    <tr>
                        <td class="table-plus">{{ $index + 1 }}</td>
                        {{-- FOTO --}}
                        <td>
                            @if($data->foto)
                                <img src="{{ asset('storage/' .$data->foto) }}" 
                                alt="Foto Mahasiswa"
                                width="60"
                                height="60"
                                style="object-fit: cover; border-radius: 30%;">
                            @else
                                <span class="text-danger">No Image</span>
                            @endif
                        </td>

                        <td>{{$data->nim}}</td>
                        <td>{{$data->nama_lengkap}}</td>
                        <td>{{$data->jenis_kelamin}}</td>
                        <td>{{$data->jurusan->nama_jurusan ?? '-'}}</td>
                        <td>{{$data->prodi->nama_prodi ?? '-'}}</td>
                        <td>
                            <button 
                                type="button" 
                                class="btn btn-info btn-sm" 
                                data-toggle="modal" 
                                datatarget="#detailModal" 
                                onclick="tampilDetail('{{ $data->id }}')"> 
                                <i class="fa fa-eye"></i>
                            </button> 

                            <a href="{{ route('mahasiswa.edit', $data->id) }}" class="btn btn-warning btn-sm" title="Edit">
                                <i class="fa fa-edit"></i>
                            </a>
                            
                            <form action="{{ route('mahasiswa.destroy', $data->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm"
                                        onclick="return confirm('Yakin hapus data?')"
                                        title="Hapus">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>

                    
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <!-- Export Datatable End -->
</div>
<div class="modal fade" id="detailModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Detail Mahasiswa</h5>
                <button type="button" class="close text-white" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <div class="text-center mb-3">
                    <img id="detailFoto" src="" width="150" height="150" style="object-fit:cover;border-radius:50%;border:1px solid #ddd;">
                </div>

                <table class="table table-bordered">
                    <tr>
                        <th width="30%">NIM</th>
                        <td id="detailNim"></td>
                    </tr>
                    <tr>
                        <th>Nama Lengkap</th>
                        <td id="detailNama"></td>
                    </tr>
                    <tr>
                        <th>Jenis Kelamin</th>
                        <td id="detailJK"></td>
                    </tr>
                    <tr>
                        <th>Tempat Lahir</th>
                        <td id="detailTempat"></td>
                    </tr>
                    <tr>
                        <th>Tanggal Lahir</th>
                        <td id="detailTgl"></td>
                    </tr>
                    <tr>
                        <th>Alamat</th>
                        <td id="detailAlamat"></td>
                    </tr>
                    <tr>
                        <th>Email</th>
                        <td id="detailEmail"></td>
                    </tr>
                    <tr>
                        <th>No HP</th>
                        <td id="detailHp"></td>
                    </tr>
                    <tr>
                        <th>Jurusan</th>
                        <td id="detailJurusan"></td>
                    </tr>
                    <tr>
                        <th>Prodi</th>
                        <td id="detailProdi"></td>
                    </tr>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
function tampilDetail(id) {
    console.log("Mengambil data mahasiswa dengan ID:", id);

    // 1. Set status teks menjadi Loading sewaktu data dimuat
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

    // 2. Ambil data ke server url backend laravel
    fetch("{{ url('/admin/mahasiswa') }}/" + id, {
        method: "GET",
        headers: {
            "X-Requested-With": "XMLHttpRequest",
            "Content-Type": "application/json"
        }
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Gagal merespon dari server.');
        }
        return response.json();
    })
    .then(res => {
        console.log("Data Berhasil Diterima:", res);

        // 3. Masukkan data teks ke elemen HTML modal
        document.getElementById('detailNim').innerText = res.nim || '-';
        document.getElementById('detailNama').innerText = res.nama_lengkap || '-';
        document.getElementById('detailJK').innerText = res.jenis_kelamin || '-';
        document.getElementById('detailTempat').innerText = res.tempat_lahir || '-';
        document.getElementById('detailTgl').innerText = res.tgl_lahir || '-';
        document.getElementById('detailAlamat').innerText = res.alamat || '-';
        document.getElementById('detailEmail').innerText = res.email || '-';
        document.getElementById('detailHp').innerText = res.no_hp || '-';

        // 4. Masukkan data relasi objek (Jurusan & Prodi)
        document.getElementById('detailJurusan').innerText = res.jurusan ? res.jurusan.nama_jurusan : '-';
        document.getElementById('detailProdi').innerText = res.prodi ? res.prodi.nama_prodi : '-';

        // 5. Masukkan Foto
        if (res.foto) {
            document.getElementById('detailFoto').src = "{{ asset('storage') }}/" + res.foto;
        } else {
            document.getElementById('detailFoto').src = "https://via.placeholder.com/150?text=No+Image";
        }
    })
    .catch(error => {
        console.error(error);
        alert('Gagal mengambil data dari server.');

        // Kembalikan teks jika error terjadi
        document.getElementById('detailNim').innerText = 'Gagal memuat data';
    });
}
</script>
@endsection