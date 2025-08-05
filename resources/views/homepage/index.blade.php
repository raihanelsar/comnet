@extends('layouts.template')
@section('content')
<div class="container">
  <!-- carousel -->
  <div class="row">
    <div class="col">
      <div id="carousel" class="carousel slide" data-ride="carousel">
        <div class="carousel-inner">
          <div class="carousel-item active">
              <img src="{{ asset('images/slide1.jpg') }}" class="d-block w-100" alt="...">
          </div>
          <div class="carousel-item">
            <img src="{{ asset('images/slide2.jpg') }}" class="d-block w-100" alt="...">
          </div>
          <div class="carousel-item">
            <img src="{{ asset('images/slide3.jpg') }}" class="d-block w-100" alt="...">
          </div>
        </div>
        <a class="carousel-control-prev" href="#carousel" role="button" data-slide="prev">
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          <span class="sr-only">Previous</span>
        </a>
        <a class="carousel-control-next" href="#carousel" role="button" data-slide="next">
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
          <span class="sr-only">Next</span>
        </a>
      </div>
    </div>
  </div>
  <!-- end carousel -->
  <!-- layanan produk -->
  <div class="row mt-4">
    <div class="col col-md-12 col-sm-12 mb-4">
      <h2 class="text-center">Layanan</h2>
    </div>
    <!-- layanan pertama -->
    <div class="col-md-4">
      <div class="card mb-4 shadow-sm">
        <a href="{{ URL::to('layanan/satu') }}">
          <img src="{{asset('images/slide1.jpg') }}" alt="foto layanan" class="card-img-top">
        </a>
        <div class="card-body">
          <a href="{{ URL::to('layanan/satu') }}" class="text-decoration-none">
            <p class="card-text">Layanan Pertama</p>
          </a>
        </div>
      </div>
    </div>
    <!-- layanan kedua -->
    <div class="col-md-4">
      <div class="card mb-4 shadow-sm">
        <a href="{{ URL::to('layanan/dua') }}">
          <img src="{{asset('images/slide2.jpg') }}" alt="foto layanan" class="card-img-top">
        </a>
        <div class="card-body">
          <a href="{{ URL::to('layanan/dua') }}" class="text-decoration-none">
            <p class="card-text">Layanan Kedua</p>
          </a>
        </div>
      </div>
    </div>
    <!-- layanan ketiga -->
    <div class="col-md-4">
      <div class="card mb-4 shadow-sm">
        <a href="{{ URL::to('layanan/tiga') }}">
          <img src="{{asset('images/slide3.jpg') }}" alt="foto layanan" class="card-img-top">
        </a>
        <div class="card-body">
          <a href="{{ URL::to('layanan/tiga') }}" class="text-decoration-none">
            <p class="card-text">Layanan Ketiga</p>
          </a>
        </div>
      </div>
    </div>
  </div>
  <!-- end layanan produk -->
  <!-- tentang toko -->
  <hr>
  <div class="row mt-4">
    <div class="col">
      <h5 class="text-center">ComNet Monitoring Jaringan</h5>
      <p>
      Comnet adalah aplikasi monitoring jaringan yang bertujuan untuk mempermudah pekerjaan network engineer dengan fitur-fitur yang telah tersedia. 
      </p>
      <p>
      Comnet juga bisa di akses dimana saja asal terhubung dengan jaringan internet dan comnet juga mempermudah untuk reporting para pekerja sehingga admin bisa memonitoring pekerjaan network angineer dengan sangat mudah. 
      </p>
      <p class="text-center">
        <a href="" class="btn btn-outline-secondary">
          Baca Selengkapnya
        </a>      
      </p>
    </div>
  </div>
  <!-- end tentang toko -->
</div>
@endsection