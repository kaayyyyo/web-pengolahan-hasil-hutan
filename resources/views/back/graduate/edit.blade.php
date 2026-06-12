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
                <h4 class="card-title">Edit Profil Lulusan</h4>
            </div>
            <form method="post" action="{{ route('graduate.update', $graduate->id) }}" enctype="multipart/form-data">
                @method('PUT')
            <div class="card-body">
                <div class="basic-form">
                    @csrf
                    <div class="row">
                        <div class="mb-3 col-md-6">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" name="name" value="{{ $graduate->name }}" class="form-control" required>
                        </div>
                        <div class="mb-3 col-md-6">
                            <label class="form-label">Tahun Lulus</label>
                            <input type="text" name="tahun_lulus" value="{{ $graduate->tahun_lulus }}" class="form-control">
                        </div>
                        <div class="mb-3 col-12">
                            <label class="form-label">Pekerjaan / Instansi Saat Ini</label>
                            <input type="text" name="pekerjaan" value="{{ $graduate->pekerjaan }}" class="form-control">
                        </div>
                        <div class="mb-3 col-12">
                            <label class="form-label">Foto <i>(biarkan kosong jika tidak ingin mengubah)</i></label>
                            @if($graduate->image)
                                <div class="mb-2">
                                    <img src="{{ $graduate->getImage() }}" height="100" style="border-radius:50%;object-fit:cover;width:100px;" class="mb-1">
                                </div>
                            @endif
                            <input type="file" name="image" class="form-control">
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <a href="{{ route('graduate') }}" class="btn btn-info">Batal</a>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
            </div>
        </div>
    </div>
</div>

@endsection
