<div>
    <h1>Yeni sayfa</h1>

    <form action="addUser" method="post">
        @csrf
        <div>
            <h4>Kullanıcı Becerileri</h4>
            <input type="checkbox" name="beceri[]" id="php" value="php">
            <label for="php">PHP</label>
            <input type="checkbox" name="beceri[]" id="java" value="java">
            <label for="java">JAVA</label>
            <input type="checkbox" name="beceri[]" id="node" value="node">
            <label for="node">NODE</label>
        </div>
        <div>
            <h4>Kullanıcı Cinsiyeti</h4>
            <input type="radio" name="cinsiyet" id="erkek" value="erkek">
            <label for="erkek">ERKEK</label>
            <input type="radio" name="cinsiyet" id="kız" value="kız">
            <label for="kız">KIZ</label>
        </div>
        <div>
            <h4>Kullanıcı Yaşı</h4>
            <input type="range" name="yas" id="yas" max="100" min="18">
        </div>
        <div>
            <h4>Kullanıcı Şehri</h4>
            <select name="city">
                <option value="istanbul">istanbul</option>
                <option value="ankara">ankara</option>
                <option value="bursa">bursa</option>
            </select>
        </div>
        <div>
            <button type="submit">Yeni Kullanıcı</button>
        </div>
    </form>
</div>





<div>

    <h1>yeni kullanıcı ekleme sayfası</h1>

<!-- <div>
    @if($errors->any())
        @foreach($errors->all() as $error)
            <div style="color:red">{{$error}}</div>
        @endforeach
    @endif
</div> -->
    
    <form action="addUser" method="post">

        @csrf
        <div class="input-form">
            <input type="text" placeholder="kullanıcı girişi" name="username" value="{{old('username')}}"class="{{ $errors->has('username') ?'input-error' : ''}}">
            <span style="color: red;font-size: 12px;">@error('username'){{$message}}@enderror</span>
        </div>
        <div class="input-form">
            <input type="text" placeholder="city" name="city" value="{{old('city')}}" class="{{ $errors->has('city') ?'input-error' : ''}}">
            <span style="color: red;font-size: 12px;">{{ $errors->first('city') }}</span>
        </div>
        <div class="input-form">
            <input type="text" placeholder="email" name="email" value="{{old('email')}}" class="{{ $errors->has('email') ?'input-error' : ''}}">
            <span style="color: red;font-size: 12px;">{{ $errors->first('email') }}</span>
        </div>
        <div class="input-form">
            <button type="submit">yeni kullanıcı</button>
        </div>
    </form>
</div>

<style>
    input {
        
        color: orange;
        border: 1px solid orange ;
        height: 35px;
        width: 200px;
        border-radius: 2px;
        margin: 10px;

    }

    button {
        
        color: orange;
        border: 1px solid orange ;
        height: 35px;
        width: 200px;
        border-radius: 2px;
        margin: 10px;
        background-color: paleturquoise;
        cursor: pointer;

    }
    .input-error {
        border:1px solid red;
        color: red;
    }
</style>