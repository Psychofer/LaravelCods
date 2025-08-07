
<x-message-banner msg="kullanıcı kaydı yapıldı " class="success" />
<x-message-banner msg="kullanıcı kaydı yapılmadı! " class="erorr" />
<x-message-banner msg="kullanıcı kaydı yarıda bırakıldı.." class="warning" />
<h1>
    About Sayfası
</h1>

<style>
    .success{
    color: red; /* Yazı rengini yeşil yapar */
    background-color: lightgreen; /* Arka plan rengini açık yeşil yapar */
    padding: 10px; /* İç boşluk ekler */
    border-radius: 5px; /* Kenarlıkların yarıçapı ekler */
    text-align: center; /* Tam ortalamasına yazı ekler */
    margin: 20px; /* Yazıyı ekrana ekler */
    font-size: 20px; /* Yazı boyutunu ekler */
    box-shadow: 5px 5px 10px rgba(0,0,0,0.2); /* Gölge ekler */
    display: flex; /* İçerikten yararlanarak satır ve sütun bazında düzenlenir */
    justify-content: center; /* İçerikten yararlanarak satır sola yaslanır */
    align-items: center; /* İçerikten yararlanarak sütun üst üstten yaslanır */
    border: 2px solid green; /* Kenarlık ekler */
    }

    .erorr{
    color: green; /* Yazı rengini yeşil yapar */
    background-color: red; /* Arka plan rengini açık yeşil yapar */
    padding: 10px; /* İç boşluk ekler */
    border-radius: 5px; /* Kenarlıkların yarıçapı ekler */
    text-align: center; /* Tam ortalamasına yazı ekler */
    margin: 20px; /* Yazıyı ekrana ekler */
    font-size: 20px; /* Yazı boyutunu ekler */
    box-shadow: 5px 5px 10px rgba(0,0,0,0.2); /* Gölge ekler */
    display: flex; /* İçerikten yararlanarak satır ve sütun bazında düzenlenir */
    justify-content: center; /* İçerikten yararlanarak satır sola yaslanır */
    align-items: center; /* İçerikten yararlanarak sütun üst üstten yaslanır */
    border: 2px solid green; /* Kenarlık ekler */
    }

    .warning{
    color: black; /* Yazı rengini yeşil yapar */
    background-color: orange; /* Arka plan rengini açık yeşil yapar */
    padding: 10px; /* İç boşluk ekler */
    border-radius: 5px; /* Kenarlıkların yarıçapı ekler */
    text-align: center; /* Tam ortalamasına yazı ekler */
    margin: 20px; /* Yazıyı ekrana ekler */
    font-size: 20px; /* Yazı boyutunu ekler */
    box-shadow: 5px 5px 10px rgba(0,0,0,0.2); /* Gölge ekler */
    display: flex; /* İçerikten yararlanarak satır ve sütun bazında düzenlenir */
    justify-content: center; /* İçerikten yararlanarak satır sola yaslanır */
    align-items: center; /* İçerikten yararlanarak sütun üst üstten yaslanır */
    border: 2px solid green; /* Kenarlık ekler */
    }

</style>
 
<!-- @include('common.inner',["sayfa"=>"bu bir about sayfasıdır."]) -->