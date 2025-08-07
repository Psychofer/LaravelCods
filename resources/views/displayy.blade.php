<div>
    <h1>resim listesi</h1>
    <a href="/uploadd">Daha Fazla Dosya Yükleyin</a>
    <br>
    <br>
    @foreach($imageData as $img)

    
    <img src="{{url('storage/'.$img->path)}}" width="100px" height="100px">

    @endforeach

</div>

