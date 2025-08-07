<div>
    <h1>Öğrenci Listesi</h1>
    <table border="1">

        @foreach($data as $student)

           <tr>
                <td>{{$student->name}}</td>
                <td>{{$student->email}}</td>
                <td>{{$student->batch}}</td>
                <td></td>

            </tr>
        @endforeach


    </table>
</div>