<div>
    <h1>Kullanıcı Sayfası</h1>

    <table border="1">
        @foreach($kullanicilar as $kullanici)
            <tr>
                <td>{{$kullanici->name}}</td>
                <td>{{$kullanici->email}}</td>
                <td>{{$kullanici->phone}}</td>
            </tr>
        @endforeach
    </table>
</div>