@extends('back.partials.master')
@section('content')

<div class="row page-titles">
    <ol class="breadcrumb">
        <li class="breadcrumb-item active"><a href="javascript:void(0)">Akademik</a></li>
        <li class="breadcrumb-item"><a href="javascript:void(0)">Profil Lulusan</a></li>
    </ol>
</div>

<div class="row">
    <div class="col-xl-12 col-xxl-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Tambah Profil Lulusan</h4>
            </div>
            <form method="post" action="{{ route('graduate.store') }}" enctype="multipart/form-data">
            <div class="card-body">
                <div class="basic-form">
                    @csrf
                    <div class="row">
                        <div class="mb-3 col-md-6">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="name" class="form-control" placeholder="Nama lengkap lulusan" required>
                        </div>
                        <div class="mb-3 col-md-6">
                            <label class="form-label">Tahun Lulus</label>
                            <input type="text" name="tahun_lulus" class="form-control" placeholder="Contoh: 2023">
                        </div>
                        <div class="mb-3 col-12">
                            <label class="form-label">Pekerjaan / Instansi Saat Ini</label>
                            <input type="text" name="pekerjaan" class="form-control" placeholder="Contoh: Staff PT. Inhutani">
                        </div>
                        <div class="mb-3 col-12">
                            <label class="form-label">Foto <i>(format jpg/png, ukuran maks 2MB)</i></label>
                            <input type="file" name="image" class="form-control">
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <a href="{{ route('graduate') }}" class="btn btn-info">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
            </div>
        </div>
    </div>
</div>

@endsection
