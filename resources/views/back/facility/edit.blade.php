@extends('back.partials.master')
@section('content')

<div class="row page-titles">
    <ol class="breadcrumb">
        <li class="breadcrumb-item active"><a href="javascript:void(0)">Profil</a></li>
        <li class="breadcrumb-item"><a href="javascript:void(0)">Fasilitas</a></li>
    </ol>
</div>

<!-- row -->
<div class="row">
    <div class="col-xl-12 col-xxl-12">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title">Edit Fasilitas</h4>
            </div>
            <form method="post" action="{{ route('facility.update', $facility->id) }}" enctype="multipart/form-data">
                @method('PUT')
            <div class="card-body">
                <div class="basic-form">
                    @csrf
                        <div class="row">
                            <div class="mb-3 col-12">
                                <label class="form-label">Nama Fasilitas</label>
                                <input type="text" name="name" value="{{ $facility->name }}" class="form-control" placeholder="Nama Fasilitas" required>
                            </div>
                            <div class="mb-3 col-12">
                                <label class="form-label">Gambar <i>(biarkan kosong jika tidak ingin mengubah)</i></label>
                                <br>
                                @if($facility->image)
                                    <img src="{{ $facility->getImage() }}" height="150" class="mb-2">
                                @endif
                                <input type="file" name="image" class="form-control">
                            </div>
                            <div class="mb-3 col-12">
                                <label class="form-label">Deksripsi</label>
                                <textarea name="description" class="form-control summernote" rows="4">{{ $facility->description }}</textarea>
                            </div>
                        </div>
                </div>
                <div class="card-footer">
                    <a href="{{ route('facility') }}" class="btn btn-info">Close</a>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@push('style')
<link href="{{ asset('backend/vendor/summernote/lite/summernote-lite.min.css') }}" rel="stylesheet">
@endpush

@push('script')
<!----summernote lite------>
<script src="{{ asset('backend/vendor/summernote/lite/summernote-lite.js') }}"></script>
<script>
    $('.summernote').summernote({
      tabsize: 2,
      height: 150,
      toolbar: [
        ['style', ['style']],
        ['font', ['bold', 'underline', 'clear', 'strikethrough', 'superscript', 'subscript' ]],
        ['fontsize', ['fontsize']],
        ['color', ['color']],
        ['para', ['ul', 'ol', 'paragraph']],
        ['height', ['height']],
        ['table', ['table']],
        ['insert', ['link', 'picture', 'video']],
        ['view', ['fullscreen', 'codeview', 'help']]
      ]
    });
</script>
@endpush
