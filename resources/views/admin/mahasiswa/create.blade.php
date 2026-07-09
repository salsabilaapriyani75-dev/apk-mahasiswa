@extends('layouts.admin')

@section('content')
<div class="min-height-200px">
	<div class="page-header">
		<div class="row">
			<div class="col-md-6 col-sm-12">
				<div class="title">
					<h4>Form Input Data Mahasiswa</h4>
				</div>
				<nav aria-label="breadcrumb" role="navigation">
					<ol class="breadcrumb">
						<li class="breadcrumb-item"><a href="index.html">Beranda</a></li>
						<li class="breadcrumb-item active" aria-current="page">Form Input Data Mahasiswa</li>
					</ol>
				</nav>
			</div>
			<div class="col-md-6 col-sm-12 text-right">
				<div class="dropdown">
					<a class="btn btn-secondary dropdown-toggle" href="#" role="button" data-toggle="dropdown">
						January 2018
					</a>
					<div class="dropdown-menu dropdown-menu-right">
						<a class="dropdown-item" href="#">Export List</a>
						<a class="dropdown-item" href="#">Policies</a>
						<a class="dropdown-item" href="#">View Assets</a>
					</div>
				</div>
			</div>
		</div>
	</div>
	<!-- Default Basic Forms Start -->
	<div class="pd-20 card-box mb-30">

		{{-- Notifikasi sukses --}}
		@if(session('success'))
			<div class="alert alert-success">
				{{ session('success') }}
			</div>
		@endif

		{{-- Error validasi --}}
		@if ($errors->any())
			<div class="alert alert-danger">
				<ul>
					@foreach ($errors->all() as $error)
						<li>{{ $error }}</li>
					@endforeach
				</ul>
			</div>
		@endif
		
		<div class="clearfix">
			<div class="pull-left">
				<h4 class="text-blue h4">Form Input Data Mahasiswa</h4>
				<p class="mb-30">Input Data Pada Form Berikut</p>
			</div>
			<div class="pull-right">
			</div>
		</div>

		<form action="{{ route('mahasiswa.store') }}" method="POST" enctype="multipart/form-data">
			@csrf

			<div class="form-group row">
				<label class="col-sm-12 col-md-2 col-form-label">NIM</label>
				<div class="col-sm-12 col-md-10">
					<input type="text" name="nim" class="form-control" value="{{ old('nim') }}" placeholder="Masukkan NIM">
				</div>
			</div>

			<div class="form-group row">
				<label class="col-sm-12 col-md-2 col-form-label">Nama Lengkap</label>
				<div class="col-sm-12 col-md-10">
					<input type="text" name="nama_lengkap" class="form-control"  value="{{ old('nama_lengkap') }}" placeholder="Masukkan Nama Lengkap">
				</div>
			</div>

			<div class="form-group row">
				<label class="col-sm-12 col-md-2 col-form-label">Jenis Kelamin</label>
				<div class="col-sm-12 col-md-10">
					<select name="jenis_kelamin" class="custom-select col-12">
						<option value="">--Pilih Jenis Kelamin--</option>
						<option value="Laki-laki" {{ old('jenis_kelamin') == 'Laki-laki' ? 'selected' : ''}}>Laki-laki</option>
						<option value="Perempuan" {{ old('jenis_kelamin') == 'Perempuan' ? 'selected' : ''}}>Perempuan</option>
					</select>
				</div>
			</div>

			<div class="form-group row">
			
				<label class="col-sm-12 col-md-2 col-form-label">Tempat Lahir</label>
				<div class="col-sm-12 col-md-10">
					<input type="text" name="tempat_lahir" class="form-control" value="{{ old('tempat_lahir') }}" placeholder="Masukkan Tempat Lahir">
				</div>
			</div>

			<div class="form-group row">
				<label class="col-sm-12 col-md-2 col-form-label">Tanggal Lahir</label>
				<div class="col-sm-12 col-md-10">
					<input type="date" name="tgl_lahir" class="form-control" value="{{ old('tgl_lahir') }}">
				</div>
			</div>

			<div class="form-group row">
				<label class="col-sm-12 col-md-2 col-form-label">Alamat Lengkap</label>
				<div class="col-sm-12 col-md-10">
					<input type="text" name="alamat" class="form-control" value="{{ old('alamat') }}" placeholder="Masukkan Alamat Lengkap">
				</div>
			</div>

			<div class="form-group row">
				<label class="col-sm-12 col-md-2 col-form-label">Nomor HP</label>
				<div class="col-sm-12 col-md-10">
					<input type="text" name="no_hp" class="form-control" value="{{ old('no_hp') }}" placeholder="Masukkan Nomor HP">
				</div>
			</div>

			<div class="form-group row">
				<label class="col-sm-12 col-md-2 col-form-label">Email</label>
				<div class="col-sm-12 col-md-10">
					<input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="Masukkan Email">
				</div>
			</div>
			
			<div class="form-group row">
							<label class="col-sm-12 col-md-2 col-form-label">Jurusan</label>
							<div class="col-sm-12 col-md-10">
								<select name="jurusan_id" class="custom-select col-12">
									<option value="">==Pilih Jurusan==</option>
									@foreach($jurusan as $item)

									<option value="{{ $item->id }}" {{ old('jurusan_id') == $item->id ? 'selected' : ''}}>{{ $item->nama_jurusan }}</option>
									
									@endforeach
								</select>
							</div>
						</div>
						
			<div class="form-group row">
							<label class="col-sm-12 col-md-2 col-form-label">Prodi</label>
							<div class="col-sm-12 col-md-10">
								<select name="prodi_id" class="custom-select col-12">
									<option value="">==Pilih Prodi==</option>
									@foreach($prodi as $item)

									<option value="{{ $item->id }}" {{ old('prodi_id') == $item->id ? 'selected' : ''}}>{{ $item->nama_prodi }}</option>
									
									@endforeach
								</select>
							</div>
						</div>			

						<div class="form-group row">
				<label class="col-sm-12 col-md-2 col-form-label">Foto Mahasiswa</label>
				<div class="col-sm-12 col-md-10">
					<input type="file" name="foto" class="form-control" value="{{ old('foto') }}">
				</div>
			</div>
			</div>

			

			<div class="form-group row">
				<label class="col-sm-12 col-md-2 col-form-label"></label>
				<div class="col-sm-12 col-md-10">
					<button type="submit" class="btn btn-primary">
					Simpan Data
				</button>
				</div>
			</div>
		</form>
	</div>
	<!-- Default Basic Forms End -->
</div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
    $(document).ready(function () {
        $('#jurusan').on('change', function () {
            let jurusanId = $(this).val();

            // Reset dropdown prodi
            $('#prodi').html('<option value="">Loading...</option>');

            // Jika jurusan belum dipilih
            if (jurusanId == '') {
                $('#prodi').html('<option value="">-- Pilih Prodi --</option>');
                return;
            }

            $.ajax({
                url: '/get-prodi/' + jurusanId,
                type: 'GET',
                dataType: 'json',
                success: function (data) {
                    let option = '<option value="">-- Pilih Prodi --</option>';
                    $.each(data, function (index, item) {
                        option += `
                            <option value="${item.id}">
                                ${item.nama_prodi}
                            </option>
                        `;
                    });
                    $('#prodi').html(option);
                },
                error: function () {
                    alert('Gagal mengambil data prodi.');
                    $('#prodi').html('<option value="">-- Pilih Prodi --</option>');
                }
            });
        });
    });
</script>