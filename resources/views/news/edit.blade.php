@extends('news.master')

@section('content')


<div class="action-bar mb-4">
    <div class="page-title">Edit News</div>
    <a href="{{ route('news.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
</div>

<input type="file" id="hiddenFileInput" accept="image/*" style="display:none;">
<div id="modalPreview">
    <div class="modal-preview-box">
        <h6>Preview Gambar</h6>
        <img id="modalPreviewImg" src="" alt="Preview">
        <div id="loadingUpload">Mengupload gambar...</div>
        <div class="modal-preview-actions">
            <button type="button" class="btn btn-secondary btn-sm" id="btnBatalPreview">Batal</button>
            <button type="button" class="btn btn-success btn-sm" id="btnSimpanGambar">Masukkan ke Konten</button>
        </div>
    </div>
</div>

<form action="{{ route('news.update', $news->ID) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="form-section">
        <label>Kategori</label>
        <select name="category_id" class="form-select">
            <option value="">-- Pilih Kategori --</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ $news->category_id == $cat->id ? 'selected' : '' }}>
                    {{ $cat->name }}
                </option>
            @endforeach
        </select>
        @error('category_id')
            <div class="text-danger" style="font-size:12px; margin-top:4px;">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-section">
        <label>Judul Berita</label>
        <input type="text" name="judul" class="form-control"
               placeholder="Masukkan judul berita..." value="{{ $news->judul }}">
        @error('judul')
            <div class="text-danger" style="font-size:12px; margin-top:4px;">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-section">
        <label>
            Detail / Konten
            <span style="font-weight:400; color:#94a3b8; text-transform:none; font-size:11px;">
            </span>
        </label>
        <textarea id="detail" name="detail" class="form-control">{{ $news->detail }}</textarea>
        @error('detail')
            <div class="text-danger" style="font-size:12px; margin-top:4px;">{{ $message }}</div>
        @enderror
    </div>

    <div class="text-end mt-2">
        <button type="submit" class="btn btn-success px-4">Update</button>
    </div>
</form>

<script src="{{ asset('summernote/summernote-bs5.min.js') }}"></script>
<script>
$(document).ready(function () {

    let pendingFile = null;

    var BtnGambar = function (context) {
        var ui = $.summernote.ui;
        var btn = ui.button({
            contents: '<i class="note-icon-picture"></i>',
            tooltip: 'Sisipkan Gambar',
            click: function () {
                $('#hiddenFileInput').val('').trigger('click');
            }
        });
        return btn.render();
    };
    $('#detail').summernote({
        placeholder: 'Tulis konten berita di sini...',
        tabsize: 2,
        height: 400,
        toolbar: [
            ['style',   ['style']],
            ['font',    ['bold', 'italic', 'underline', 'strikethrough', 'clear']],
            ['color',   ['color']],
            ['para',    ['ul', 'ol', 'paragraph']],
            ['insert',  ['link', 'btnGambar', 'hr']],
            ['view',    ['fullscreen', 'codeview']],
        ],
        buttons: {
            btnGambar: BtnGambar
        }
    });
    $('#hiddenFileInput').on('change', function () {
        const file = this.files[0];
        if (!file) return;

        pendingFile = file;
        const reader = new FileReader();
        reader.onload = function (e) {
            $('#modalPreviewImg').attr('src', e.target.result);
            $('#modalPreview').addClass('show');
        };
        reader.readAsDataURL(file);
    });
    $('#btnSimpanGambar').on('click', function () {
        if (!pendingFile) return;

        $('#loadingUpload').show();
        $('#btnSimpanGambar, #btnBatalPreview').prop('disabled', true);

        const formData = new FormData();
        formData.append('file', pendingFile);
        formData.append('_token', '{{ csrf_token() }}');

        $.ajax({
            url: '{{ route("news.upload-gambar") }}',
            method: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function (res) {
                $('#detail').summernote('insertImage', res.url);
                tutupModal();
            },
            error: function () {
                alert('Gagal upload gambar. Coba lagi.');
                tutupModal();
            }
        });
    });
    $('#btnBatalPreview').on('click', tutupModal);
    $('#modalPreview').on('click', function (e) {
        if ($(e.target).is('#modalPreview')) tutupModal();
    });

    function tutupModal() {
        $('#modalPreview').removeClass('show');
        $('#modalPreviewImg').attr('src', '');
        $('#loadingUpload').hide();
        $('#btnSimpanGambar, #btnBatalPreview').prop('disabled', false);
        $('#hiddenFileInput').val('');
        pendingFile = null;
    }

});
</script>

@endsection