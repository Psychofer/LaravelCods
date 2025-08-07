<div>
    <h1>Email ayrıntıları</h1>
    <form action="send-email" method="post">
        @csrf
            <input type="text" name="to" placeholder="eposta adresini giriniz">
            <br>
            <br>
            <input type="text" name="subject" placeholder="konu giriniz">
            <br>
            <br>
            <textarea name="message" id="" cols="30" rows="10" placeholder="mesaj giriniz"></textarea>
            <br>
            <br>
            
        <button type="submit" class="btn btn-primary">Gönder</button>
    </form>
</div>
