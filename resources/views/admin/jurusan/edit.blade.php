@extends('layouts.admin')

@section('content')
<div class="min-height-200px">
	<div class="page-header">
		<div class="row">
			<div class="col-md-6 col-sm-12">
				<div class="title">
					<h4>Edit Data Jurusan</h4>
				</div>
				<nav aria-label="breadcrumb" role="navigation">
					<ol class="breadcrumb">
						<li class="breadcrumb-item"><a href="index.html">Beranda</a></li>
						<li class="breadcrumb-item active" aria-current="page">Edit Data Jurusan</li>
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
				<h4 class="text-blue h4">Edit Data Jurusan</h4>
				<p class="mb-30">Edit Data Pada Form Berikut</p>
			</div>
			<div class="pull-right">
			</div>
		</div>


		<form action="{{ route('jurusan.update', $jurusan->id) }}" method="POST">
			@csrf
            @method('PUT')

			<div class="form-group row">
				<label class="col-sm-12 col-md-2 col-form-label">Nama Jurusan</label>
				<div class="col-sm-12 col-md-10">
					<input type="text" name="nama_jurusan" class="form-control" value="{{ old('jurusan', $jurusan->nama_jurusan) }}" placeholder="Masukkan jurusan">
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