{{-- resources/views/posts/form.blade.php --}}

<form method="POST" action="{{ $action }}" enctype="multipart/form-data" id="postForm">
    @csrf
    @if(($method ?? 'POST') === 'PUT') @method('PUT') @endif

    <div>
        <label>Заголовок</label>
        <input name="title" value="{{ old('title', $post->title ?? '') }}">
        @error('title') <div style="color:red;">{{ $message }}</div> @enderror
    </div>

    <div>
        <label>Текст</label>
        <textarea name="body">{{ old('body', $post->body ?? '') }}</textarea>
        @error('body') <div style="color:red;">{{ $message }}</div> @enderror
    </div>

    <div>
        <label>Изображение</label>
        <input type="file" id="imageInput" name="image">
        <img id="preview" style="max-width:100%; margin-top:10px;" 
             @if(!empty($post->image)) src="{{ asset('storage/'.$post->image) }}" @endif>
        @error('image') <div style="color:red;">{{ $message }}</div> @enderror
    </div>

    <button type="submit">Сохранить</button>
</form>

<link href="https://unpkg.com/cropperjs/dist/cropper.min.css" rel="stylesheet"/>
<script src="https://unpkg.com/cropperjs"></script>

<script>
let cropper;
const imageInput = document.getElementById('imageInput');
const preview = document.getElementById('preview');
const form = document.getElementById('postForm');

imageInput.addEventListener('change', function(e){
    const file = e.target.files[0];
    if(!file) return;
    const url = URL.createObjectURL(file);
    preview.src = url;
    if (cropper) cropper.destroy();
    cropper = new Cropper(preview, { aspectRatio: 1200/600, viewMode: 1 });
});

form.addEventListener('submit', function(e){
    if (!cropper) return; // обычная отправка
    e.preventDefault();

    cropper.getCroppedCanvas({ width: 1200, height: 600 }).toBlob(function(blob){
        const fd = new FormData();
        fd.append('_token', '{{ csrf_token() }}');
        fd.append('title', document.querySelector('[name=title]').value);
        fd.append('body', document.querySelector('[name=body]').value);
        fd.append('image', blob, 'cropped.jpg');

        fetch("{{ $action }}", { method: '{{ $method ?? "POST" }}', body: fd })
            .then(res => {
                if (res.redirected) {
                    window.location = res.url;
                } else {
                    return res.text().then(t => console.log(t));
                }
            })
            .catch(err => console.error(err));
    }, 'image/jpeg', 0.9);
});
</script>

