@extends('layouts.dashboard')
@section('content')
<div class="container-fluid">
  <div class="row">
    <div class="col-6 col-lg-3">
      <div class="small-box bg-primary">
        <div class="inner">
          <h3>0</h3>

          <p>Total Ticket</p>
        </div>
        <div class="icon">
          <i class="ion ion-pricetags"></i>
        </div>
        <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
      </div>
    </div>
    <div class="col-6 col-lg-3">
      <div class="small-box bg-info">
        <div class="inner">
          <h3>0</h3>

          <p>Ticket Open</p>
        </div>
        <div class="icon">
          <i class="ion ion-pricetags"></i>
        </div>
        <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
      </div>
    </div>
    <div class="col-6 col-lg-3">
      <div class="small-box bg-success">
        <div class="inner">
          <h3>0</h3>

          <p>Ticket Pending</p>
        </div>
        <div class="icon">
          <i class="ion ion-pricetags"></i>
        </div>
        <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
      </div>
    </div>

    <div class="col-6 col-lg-3">
      <div class="small-box bg-primary">
        <div class="inner">
          <h3>20</h3>

          <p>In SLA</p>
        </div>
        <div class="icon">
          <i class="ion ion-pricetags"></i>
        </div>
        <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
      </div>
    </div>
  </div>
  <div class="col-6 col-lg-3">
      <div class="small-box bg-danger">
        <div class="inner">
          <h3>20</h3>

          <p>Out SLA</p>
        </div>
        <div class="icon">
          <i class="ion ion-pricetags"></i>
        </div>
        <a href="#" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
      </div>
    </div>
  </div>
  <!---End Of Ticket--->


@endsection