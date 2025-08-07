<div>
    <h1>bu anasayfadır</h1>
    <!-- <h3>{{URL::current()}}</h3>
    <h3>{{URL::full()}}</h3> -->

    <h3>{{url()->current()}}</h3>
    <h3>{{url()->full()}}</h3>


    <a href="{{URL::to('/aboutt')}}">Hakkında sayfası</a>
    <a href="{{URL::to('/aboutt',['ferhad'])}}">Hakkında sayfası KidsURL</a>

</div>