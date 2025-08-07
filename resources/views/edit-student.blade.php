<div>
    <h1>güncelleme öğrenci ayarları</h1>

    <form action="/edit-student/{{$data->id}}" method="post">
        <input type="hidden" name="_method" value="put">
        @csrf
        <input type="text" name="name" value="{{$data->name}}" placeholder="Adınızı giriniz">
        <br>
        <br>
        <input type="text" name="email" value="{{$data->email}}" placeholder="emaili giriniz">
        <br>
        <br>
        <input type="text" name="phone" value="{{$data->phone}}" placeholder="telefonu giriniz">
        <br>
        <br>
        <button type="submit">Güncelle</button>
        <a href="/list"><button type="button">İptal</button></a>
    </form>
</div>