@extends('news.master')

@section('content')

<link rel="stylesheet" href="{{ asset('summernote/summernote-bs5.min.css') }}">

<style>
    .form-section {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 28px 32px;
        margin-bottom: 20px;
    }
    .form-section label {
        font-weight: 600;
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #475569;
        margin-bottom: 8px;
        display: block;
    }
    .form-control, .form-select {
        border: 1.5px solid #e2e8f0;
        border-radius: 8px;
        font-size: 14px;
        padding: 10px 14px;
        transition: border-color 0.2s;
    }
    .form-control:focus, .form-select:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59,130,246,0.1);
    }
    .action-bar { display: flex; justify-content: space-between; align-items: center; }
    .page-title { font-size: 20px; font-weight: 700; color: #1e293b; }

    /* Modal Preview */
    #modalPreview {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(0,0,0,0.6);
        z-index: 99999;
        align-items: center;
        justify-content: center;
    }
    #modalPreview.show { display: flex; }
    .modal-preview-box {
        background: #fff;
        border-radius: 12px;
        padding: 24px;
        max-width: 520px;
        width: 90%;
        box-shadow: 0 20px 60px rgba(0,0,0,0.3);
    }
    .modal-preview-box h6 {
        font-weight: 700;
        font-size: 15px;
        color: #1e293b;
        margin-bottom: 16px;
    }
    .modal-preview-box img {
        width: 100%;
        max-height: 300px;
        object-fit: contain;
        border-radius: 8px;
        border: 1.5px solid #e2e8f0;
        margin-bottom: 16px;
        display: block;
    }
    .modal-preview-actions { display: flex; gap: 10px; justify-content: flex-end; }
    #loadingUpload {
        display: none;
        text-align: center;
        padding: 8px 0;
        font-size: 13px;
        color: #64748b;
    }
</style>

<div class="action-bar mb-4">
    <div class="page-title">Tambah News</div>
    <a href="{{ route('news.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
</div>

{{-- Input file hidden — dikontrol JS kita sendiri --}}
<input type="file" id="hiddenFileInput" accept="image/*" style="display:none;">

{{-- Modal Preview Gambar --}}
<div id="modalPreview">
    <div class="modal-preview-box">
        <h6>Preview Gambar</h6>
        <img id="modalPreviewImg" src="" alt="Preview">
        <div id="loadingUpload">Mengupload gambar...</div>
        <div class="modal-preview-actions">
            <button type="button" class="btn btn-secondary btn-sm" id="btnBatalPreview">Batal</button>
            <button type="button" class="btn btn-success btn-sm" id="btnSimpanGambar">✓ Masukkan ke Konten</button>
        </div>
    </div>
</div>

<form action="{{ route('news.store') }}" method="POST">
    @csrf

    <div class="form-section">
        <label>Kategori</label>
        <select name="category_id" class="form-select">
            <option value="">-- Pilih Kategori --</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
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
               placeholder="Masukkan judul berita..." value="{{ old('judul') }}">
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
        <textarea id="detail" name="detail" class="form-control">{{ old('detail') }}</textarea>
        @error('detail')
            <div class="text-danger" style="font-size:12px; margin-top:4px;">{{ $message }}</div>
        @enderror
    </div>

    <div class="text-end mt-2">
        <button type="submit" class="btn btn-success px-4">Simpan</button>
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