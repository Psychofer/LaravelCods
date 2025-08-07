<div>
    <h1>Kullanıcılar Listesi</h1>
    

    <table border="1">
       
        @foreach($users as $user)
            <tr>
                <td>{{$user->name}}</td>
                <td>{{$user->email}}</td>
                <td>{{$user->email_verified_at}}</td>
                <td>{{$user->password}}</td>
                <td></td>
            </tr>
        @endforeach

    </table>
</div>