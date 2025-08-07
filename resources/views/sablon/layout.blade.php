<!DOCTYPE html>
<html lang="en">
<head>
    
    <title>@yield('title')</title>
    <style>
        .footer {
            position: absolute;
            bottom: 0;
            text-align: center;
            width: 100%;
            background-color: rgb(140, 46, 227);
            padding: 10px;
        }

        .main {
            text-align: center;
            margin:50px;
            padding: 10px;
            background-color: rgb(37, 237, 190);
            border-radius: 10px;
        }
    </style>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.min.css" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/js/bootstrap.min.js" ></script>
</head>
<body>
    <div>
        <ul>
            <li><a href="">Ev sayfası</a></li>
            <li><a href="">Giriş sayfası</a></li>
            <li><a href="">Kayıt sayfası</a></li>
        </ul>
    </div>

    <div>
        @section('main')
            <h3>bu bir parent özelliğidir</h3>
        @show
    </div>

    <div class="footer">
        <p>Bu bir ev sayfasıdır.</p>

    </div>
</body>
</html>

