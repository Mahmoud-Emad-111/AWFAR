@extends('layouts.admin.app')
@section('title', __('dashboard.show_client'))
@section('content')
<style>
  .row-info{
    display: flex;
    justify-content: flex-start;
    align-items: center;
    flex-wrap: wrap;
  }
  .client-number span
  {
    padding: 25px 35px;
    border-radius:50%;
    background-color:blue;
    color:#fff;
    font-size:25px;
  }
  .info .info-data {
    display: flex ;
    flex-direction: row;
    align-items: baseline;
  }
  .info .info-data p {
    margin:4px 0;
    font-weight:800;
    font-size:20px;
  }
  .info .info-data span {
    padding: 0 10px;
    font-size: 18px;
    color:#666;
  }
  .trip-info {
    display:flex;
    flex-direction:row;
    flex-wrap:wrap;
  }
  .trip-info .trip {
    display: flex;
    flex-direction: row;
    align-items: center;
  }
</style>
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center">
                <h1 class="flex-grow-1 fs-3 fw-semibold my-2 my-sm-3">{{ __('dashboard.show_client') }}</h1>
                <nav class="flex-shrink-0 my-2 my-sm-0 ms-sm-3" aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.home') }}">{{ __('dashboard.home') }}</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">
                            <a href="{{ route('admin.clients.index') }}">{{ __('dashboard.clients') }}</a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">{{ __('dashboard.show_client') }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <!-- Dynamic Table with Export Buttons -->
    <section style="width: 95%; margin: 30px auto;">
    <div class="row gutters-sm">
      <div class="col-md-5 mb-3">
        <div class="card">
          <div class="card-body">
            <div class="d-flex flex-column align-items-center text-center">
              @foreach($client->media as $media)
                <img src="{{ asset('storage/app/public/'.$media->path) }}" alt="Admin" class="rounded-circle" width="150">
              @endforeach
              <div class="mt-2">
                <h4>{{ $client->full_name }}</h4>
                {{-- <p class="text-secondary mb-1">سواق قد الدنيا </p> --}}
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-md-7 mb-3">
        <div class="card">
          <div class="card-body">
            <div class="row">
              <div class="col-sm-4">
                <h6 class="mb-0">
                    <i class="fa fa-lg fa-user text-primary" aria-hidden="true"></i>
                    {{ __('dashboard.full_name') }}</h6>
              </div>
              <div class="col-sm-8 text-secondary">
                {{ $client->full_name }}
              </div>
            </div>
            <hr>
            <div class="row">
              <div class="col-sm-4">
                <h6 class="mb-0">
                    <i class="fa fa-lg fa-envelope text-primary" aria-hidden="true"></i>
                    {{ __('dashboard.email') }}</h6>
              </div>
              <div class="col-sm-8 text-secondary">
                {{ $client->email }}
              </div>
            </div>
            <hr>
            <div class="row">
              <div class="col-sm-4">
                <h6 class="mb-0">
                    <i class="fa fa-lg fa-phone text-primary" aria-hidden="true"></i>
                    {{ __('dashboard.phone') }}</h6>
              </div>
              <div class="col-sm-8 text-secondary">
                {{ $client->phone }}
              </div>
            </div>
            <hr>
            <div class="row">
              <div class="col-sm-4">
                <h6 class="mb-0">
                    <i class="fa fa-lg fa-map-marker-alt text-primary" aria-hidden="true"></i>
                    {{ __('dashboard.address') }}</h6>
              </div>
              <div class="col-sm-8 text-secondary">
                {!! $client->address !!}
              </div>
            </div>
            <hr>
            <div class="row">
              <div class="col-sm-4">
                <h6 class="mb-0">
                    <i class="fa fa-lg fa-check-square  text-primary" aria-hidden="true"></i>
                    {{ __('dashboard.is_active') }}</h6>
              </div>
              <div class="col-sm-8 text-secondary">
                @if($client->is_active)
                  <span class="badge bg-success">{{ __('dashboard.active') }}</span>
                @else
                  <span class="badge bg-danger">{{ __('dashboard.inactive') }}</span>
                @endif
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>


    <section>
    <div  style="width: 95%;margin: 0 auto">
      <div class="card mt-3">
      <div class="container">
        <div class="row row-info">
          <div class="client-number col-md-3 d-flex mb-2 mt-2" style="flex-direction: column; align-items:center;">
            <span style="padding: 35px 50px">1</span>
          </div>
          <div class="client-info col-md-8 mb-2 mt-2">
            <div class="info">
              <div class="info-data"><p >اسم السائق :</p> <span>Ali</span></div>
              <div class="info-data"><p > تاريخ الرحله :</p> <span>25/10/2024</span></div>
              <div class="info-data"><p > الرحله من  :</p> <span>المعادي</span></div>
              <div class="info-data"><p > الرحله الي :</p> <span>ميت غمر</span></div>
              <div class="info-data">
                <div class="trip-info">
                  <div class="trip">
                  <p >  المسافه :</p> <span> 3 كيلو</span>
                  </div>
                  <div class="trip" style="padding:0 7px;">
                  <p > وقت الرحله  :</p> <span> 20 دقيقه</span>
                  </div>
                  <div class="trip" style="padding:0 7px;">
                  <p >  سعر الرحله  :</p> <span>100 جنيه </span>
                  </div>
                  <div class="trip" style="padding:0 7px;">
                  <p >  طريقه الدفع :</p> <span> كاش</span>
                  </div>
                </div>
              </div>
              <div class="info-data" style="align-items:center;"><p >تقييم السائق :</p> <span>رجوله</span></div>
              <div class="info-data" style="align-items:center;"><p >تعليق السائق :</p> <span>رجوله برضوا</span></div>

            </div>
          </div>
        </div>
      </div>
      </div>
    </div>
    </section>
@endsection
