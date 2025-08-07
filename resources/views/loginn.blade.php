<x-layout>
    <x-slot name="title">Giriş sayfası</x-slot>
    <x-slot name="main">
        <h1 id="heading" class="heading">Kullanıcı giriş sayfası</h1>
        <div class="mb-3 row">
    <label for="staticEmail" class="col-sm-2 col-form-label">Email</label>
    <div class="col-sm-10">
      <input type="text" class="form-control" id="staticEmail" value="email@example.com">
    </div>
  </div>
  <div class="mb-3 row">
    <label for="inputPassword" class="col-sm-2 col-form-label">Password</label>
    <div class="col-sm-10">
      <input type="password" class="form-control" id="inputPassword">
    </div>
        </div>

        <button onclick="makeGreen()" type="button" class="btn btn-primary">Giriş Yap</button>
        <button onclick="makeBlue()" type="button" class="btn btn-primary">Mavi Yap</button>
    </x-slot>
</x-layout>

<!-- şablon kodları -->

@extends('sablon.layout')
@section('title', 'Giriş sayfası')

@section('main')

  <div class="main">
    <h1>Kullanıcı Giriş</h1>

    <form action="" method="post">
      <input type="text" placeholder="isim giriniz">
      <br>
      <br>
      <input type="password" placeholder="şifre giriniz">
      <br>
      <br>
      <button type="button" class="btn btn-primary">Giriş</button>
    </form>
    
  </div>

@endsection

