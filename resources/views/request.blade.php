<div>
    <h1>Request sayfası</h1>
    <form action="request" method="post">
        @csrf
        <input type="text" name="name" placeholder="İsim giriniz">
        <br>
        <br>
        <input type="password" name="password" placeholder="Şifre giriniz">
        <br>
        <br>
        <button type="submit">Kaydet</button>

    </form>
</div>
