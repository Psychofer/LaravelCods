<div>
    <h1>Profil Sayfası</h1>

    @if(session('user'))
    <h2>Hoşgeldin, {{ session('user')}}</h2>
    @else
    <h2>Giriş yapmadınız. <a href="giris">login</a> </h2>
    @endif

</div>
<a href="logout">logout</a>

<br>
<br>

{{ print_r(session('allData')['user'])}}