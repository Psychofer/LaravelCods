<div>

    <h1>Dosya Yükleme</h1>

    <form action="upload" method="post" enctype="multipart/form-data">
        @csrf
        <input type="file" name="file">
        <button type="submit">Yükle</button>

    </form>

    
</div>
