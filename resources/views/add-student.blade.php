<div>
    <h1>Yeni Öğrenci Ekle</h1>
    <form action="add" method="post">
        @csrf
        <input type="text" name="name" placeholder="Adınızı giriniz">
        <br>
        <br>
        <input type="text" name="email" placeholder="emaili giriniz">
        <br>
        <br>
        <input type="text" name="phone" placeholder="telefonu giriniz">
        <br>
        <br>
        <button type="submit">Öğrenci Ekle</button>
    </form>
    
    
</div>
