
@include('common.header')

<x-message-banner msg="kullanıcı başarıyla eklendi" class="success" />
<x-message-banner msg="kullanıcı oturumu başarıyla kapatıldı" class="success" />
<x-message-banner msg="kullanıcı oturumdan çıktı" class="erorr" />
<x-message-banner msg="kullanıcı oturumu tamamlamadı" class="warning" />
<h1>Home Sayfası</h1>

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

@include('common.inner',["sayfa"=>"bu home sayfasıdır"])

<h1>{{$name}}</h1>
<h1>{{rand()}}</h1>
<h1>{{print_r($users)}}</h1>
<h1>{{$users[0]}}</h1>

<div>
    @if($name=='anil')
    <h1>Hello Anil!</h1>
    @elseif($name=='sam')
    <h1>Hello Sam!</h1>
    @else
    <h1>Hello peter!</h1>
    @endif 
</div>

<div>
    @for($i=0;$i<=10;$i++)
    <h4>{{$i}}</h4>
    @endfor
</div>

<div>
    @foreach($users as $user)
    <h4>{{$user}}</h4>
    @endforeach
</div>