<div>
    <h1>Kullanıcı Formu</h1>

    <form action="route" method="post">

        <input type="hidden" name="_method" value="delete">
        <input type="text" name="user" placeholder="adınızı giriniz">
        @csrf
        <br>
        <br>
        <input type="password" name="password" placeholder="parolanızı giriniz">
        <br>
        <br>
        <button type="submit">Gönder</button>


    </form>
</div>