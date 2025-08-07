<div>
    <h1>Öğrenci Listesi</h1>
    <form action="search" method="get">
        <input type="text" name="search"
        placeholder="Adı ara"
        value={{@$search}}
        >
        <button type="submit">Ara</button>

    </form>
    <form action="delete-multi" method="post">
        @csrf
        <button type="submit">Sil</button>
        <br>
    
        <table border="1">
            <tr>
                <th>seçim</th>
                <th>Adı</th>
                <th>Email</th>
                <th>Telefon</th>
                <th>Kayıt Tarihi</th>
                <th>İşlemler</th>
            </tr>
            </tr>
            @foreach($students as $student)
                <tr>
                    <td><input type="checkbox" name="ids[]" value="{{$student->id}}"></td>
                    <td>{{$student->name}}</td>
                    <td>{{$student->email}}</td>
                    <td>{{$student->phone}}</td>
                    <td>{{$student->created_at}}</td>
                    <td>
                        <a href="{{'delete/'.$student->id}}">Silme</a>
                        <a href="{{'edit/'.$student->id}}">Düzenle</a>
                    </td>
                    <td></td>
                </tr>
            @endforeach
        </table>
    </form>
    <br>
    <br>
    {{$students->links()}}
        
    
</div>

<style>
    .w-5.h-5 {

        width: 15px;
        height: 15px;
        background-color: red;
        margin-right: 10px;
        cursor: pointer;

    }
</style>