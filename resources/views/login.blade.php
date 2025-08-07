<div>
    <h1>Kullanıcı Girişi</h1>

    @if(session('message'))
    <span class="success-message">{{session('message')}}</span>
    @endif

    @if(session('name'))
    <span class="success-message">{{session('name')}}</span>
    @endif
    
    {{session()->keep(['name'])}}
    <form action="giris" method="post">
        @csrf
        <input type="text" name="user" placeholder="İsim giriniz">
        <br>
        <br>
        <input type="password" name="password" placeholder="şifre giriniz">
        <br>
        <br>
        <input type="text" name="phone" placeholder="telefon giriniz">
        <br>
        <br>
        <button type="submit">Yeni Kullanıcı</button>


    </form>
</div>

<style>
    .success-message{
        background-color: darkseagreen;
        padding: 2px 20px;
        margin-bottom: 10px;
        display: inline-block;
        border-radius: 2px;

    }
</style>
