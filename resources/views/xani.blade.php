<x-layout>
    <x-slot name="title">Ev sayfası</x-slot>
    <x-slot name="main">
        <h1 class="heading">Ev sayfası</h1>
        <h2>Hoş geldiniz</h2>
        <p>Bu bir ev sayfasıdır.</p>
    </x-slot>
</x-layout>

<!-- şalbon kodları -->

@extends('sablon.layout')
@section('title', 'xani sayfası')

@section('main')
@parent
  <div class="main">
    <h1>Kullanıcı Ev Sayfası</h1>
    <h3>bu kullanıcı ev sayfası alt metnidir.</h3>
    <button type="button" class="btn btn-primary">Primary</button>
    <button type="button" class="btn btn-secondary">Secondary</button>
    <button type="button" class="btn btn-success">Success</button>
    <button type="button" class="btn btn-danger">Danger</button>
    <button type="button" class="btn btn-warning">Warning</button>
    <button type="button" class="btn btn-info">Info</button>
    <button type="button" class="btn btn-light">Light</button>
    <button type="button" class="btn btn-dark">Dark</button>

    <button type="button" class="btn btn-link">Link</button>
    
  </div>

@endsection
