@extends('layouts.admin')

@section('content')
<div class="min-height-200px">
	<div class="page-header">
		<div class="row">
			<div class="col-md-6 col-sm-12">
				<div class="title">
					<h4>Form Input Data Prodi</h4>
				</div>
				<nav aria-label="breadcrumb" role="navigation">
					<ol class="breadcrumb">
						<li class="breadcrumb-item"><a href="index.html">Beranda</a></li>
						<li class="breadcrumb-item active" aria-current="page">Form Input Data Prodi</li>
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
				<h4 class="text-blue h4">Form Input Data Prodi</h4>
				<p class="mb-30">Input Data Pada Form Berikut</p>
			</div>
			<div class="pull-right">
			</div>
		</div>


		<form action="{{ route('prodi.update', $prodi->id) }}" method="POST">
			@csrf
            @method('PUT')
            
			<div class="form-group row">
				<label class="col-sm-12 col-md-2 col-form-label">Nama Prodi</label>
				<div class="col-sm-12 col-md-10">
					<input type="text" name="nama_prodi" class="form-control" value="{{ old('prodi', $prodi->nama_prodi) }}" placeholder="Masukkan prodi">
				</div>
			</div>

			<div class="form-group row">
					<label class="col-sm-12 col-md-2 col-form-label">Jurusan</label>
						<div class="col-sm-12 col-md-10">
							<select name="jurusan_id" class="custom-select col-12">
								<option value="">==Pilih Jurusan==</option>

								@foreach($jurusan as $item)

									<option value="{{ $item->id}}" {{ old('jurusan_id', $prodi->jurusan_id) == $item->id ? 'selected' : ''}}>
										{{ $item->nama_jurusan}}
									</option>

								@endforeach
							</select>
						</div>
			</div>

			<div class="form-group row">
				<label class="col-sm-12 col-md-2 col-form-label"></label>
				<div class="col-sm-12 col-md-10">
					<button type="submit" class="btn btn-primary">
					Update Data
				</button>
				</div>
			</div>
		</form>
	</div>
	<!-- Default Basic Forms End -->
</div>
							
@endsection