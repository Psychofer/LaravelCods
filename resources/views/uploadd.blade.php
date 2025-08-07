<div>
    <h1>fotoğraf yükleme sayfası</h1>
    <form action="/uploadd" method="post" enctype="multipart/form-data">
        @csrf
        <input type="file" name="file">
        <br>
        <br>
        <button type="submit">Yükle</button>

    </form>
</div>

