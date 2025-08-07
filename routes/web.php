<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KullaniciController;
use App\Http\Controllers\CihazController;
use App\Http\Controllers\MailController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OgrenciController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\RouteController;
use App\Http\Controllers\SellerController;
use App\Http\Controllers\RequestController;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\UploadController;
use App\Http\Controllers\ImageController;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

use App\Http\Middleware\YasKontrolu;
use App\Http\Middleware\UlkeKontrolu;

use Illuminate\Support\Str;


Route::get('/', function () {
    return view('frist');
});

Route::get('/home', function () {
    return view('home');
});

Route::get('/test', function () {
    return view('home');
});

Route::redirect('/home','/');

Route::get('/about/{name}', function ($name) {
    echo $name;
    return view('about',['name' => $name]); 
});

Route::get('user',[UserController::class,'getUser']);
Route::get('about/{name}',[UserController::class,'aboutUser']);
Route::get('admin-login',[UserController::class,'adminLogin']);

Route::view('home','home');
Route::view('about','about');
Route::view('admin','admin.login');

Route::get('user-home',[UserController::class,'userHome']);
Route::get('user-about',[UserController::class,'userAbout']);
Route::get('admin-login',[UserController::class,'adminnLogin']);

//a

Route::view('user-form','user-form');
Route::view('homee','homee');
Route::view('user','homee');
Route::view('welcome','welcome');

Route::view('aboutt','aboutt');
Route::view('aboutt/{name}','aboutt');



Route::post('addUser',[UserController::class,'addUser']);

Route::view('home/profile/user','ev')->name('hm');
Route::view('home/username/{name}','ev')->name('user');

Route::get('show',[HomeController::class,'show']);
Route::get('user',[HomeController::class,'user']);

//b

Route::prefix('ogrenci')->group(function(){

    Route::view('home','ev');
    Route::get('show',[HomeController::class,'show']);
    Route::get('add',[HomeController::class,'add']);
});

Route::prefix('ogrenci/india')->group(function(){

    Route::view('home','ev');
    Route::get('show',[HomeController::class,'show']);
    Route::get('add',[HomeController::class,'add']);
});

//c
Route::controller(OgrenciController::class)->group(function(){
    
    Route ::get('show','show');
    Route ::get('add', 'add');
    Route ::get('delete', 'delete');
    Route ::get('about/{name}','about');
});

//2. yöntem
Route::view ('home','evim')->middleware('check1');

Route::middleware('check1')->group(function(){
    
    Route::view ('hak','hakkinda');
    Route::view ('liste','hakkinda');
    Route::view ('bag','hakkinda');
    Route::view ('ilet','hakkinda');
    Route::view ('galeri','hakkinda');
});

//3. yöntem, tek bir rota ya birden fazla ara yazılıma yer vermek..

Route::view('home','evim')->middleware([YasKontrolu::class,UlkeKontrolu::class]);
Route::view('hak','hakkinda')->middleware(YasKontrolu::class);

//d
Route::get('users',[KullaniciController::class,'users']);
Route::get('students',[StudentController::class,'getStudents']);

Route::get('user',[UserController::class,'getUser']);

Route::get('kullanici',[UsersController::class,'queries']);


Route::get('kullanici',[KullaniciController::class,'queries']);

//e
Route::get('route',[RouteController::class,'any']);
Route::post('route',[RouteController::class,'any']);
Route::put('route',[RouteController::class,'any']);
Route::delete('route',[RouteController::class,'any']);

Route::match(['get','post'],'route',[RouteController::class,'group1']);
Route::match(['put','delete'],'route',[RouteController::class,'group2']);
Route::any('route',[RouteController::class,'any']);

Route::view('form','route');

//e
Route::view('form','request');
Route::post('request',[RequestController::class,'login']);

//f

Route::view('giris','login');
Route::view('profile','profile');
Route::post('giris',[SessionController::class,'login']);
Route::get('logout',[SessionController::class,'logout']);

//g flash session veriler yalnızca bir defa ssklanır ve sonra silinir 

Route::view('giris','login');
Route::post('giris',[SessionController::class,'addUser']);

//h  dosya yükleme 

Route::view('upload','upload');
Route::post('upload',[UploadController::class,'upload']);

//ı

Route::middleware('SetLang')->group(function(){

    Route::view('diller','diller');

    // Route::get('/dabout/{lang}',function($lang){
    // App::setLocale($lang);
    // return view('dabout');
    // });
    Route::view('dabout','dabout');

    Route::get('setlang/{lang}',function($lang){
    Session::put('lang',$lang);
    return redirect('/diller');
    });
});

//j

Route::view('add','add-student');
Route::post('add',[StudentController::class,'add']);

Route::get('list',[StudentController::class,'list']);

Route::get('delete/{id}',[StudentController::class,'delete']);

Route::get('edit/{id}',[StudentController::class,'edit']);

Route::put('edit-student/{id}',[StudentController::class,'editStudent']);

Route::get('search',[StudentController::class,'search']);

Route::post('delete-multi',[StudentController::class,'deleteMultiple']);

//k

Route::view('uploadd','uploadd');
Route::post('uploadd',[ImageController::class,'upload']);
Route::get('list',[ImageController::class,'list']);

//l

Route::view('home','xani');
Route::view('about','sayfabilgi');
Route::view('login','loginn');
Route::view('admin','admin');

//m

Route::get('list',[StudentController::class,'list']);
Route::get('save',[StudentController::class,'save']);

//n - birebir ilişki

Route::get('list',[SellerController::class,'list']);
Route::get('many-rel',[SellerController::class,'manyRel']);
Route::get('many-to-one',[SellerController::class,'ManyToOne']);

//o ; fluent strings

$data="hi.let's learn laravel";
// $data=Str::ucfirst($data);
// $data=Str::replaceFirst("Hi","Hello",$data);
// $data=Str::camel($data);

$data=Str::of($data)->ucfirst($data)->replaceFirst("Hi","Hello",$data)->camel($data);

echo $data;

//p ; rota modeli bağlamı.. modelimizi rotaya enjekte edebileceğimiz anlamına geliyor. böylece verileri minumum kodla alabiliriz.

Route::get("cihaz/{key:name}",[CihazController::class,'index']);

//r ; email gönderme ,oluşturma

Route::post('send-email',[MailController::class,'sendEmail']);
//s: http ile eposta göderme
Route::view('send-email','send-email');

//t : API iki proje arasında veri paylaşmanın bir yoludur.


