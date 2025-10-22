@extends('layout.backend')
@section('title','Dashboard')
@section('content')
    <div class="col-lg-9 col-md-12 col-xs-12 royal-add-property-area section_100 pl-0 user-dash2">
        @include('include.backend-mobile-nav')
        <div class="dashborad-box stat bg-white">
            <h4 class="title">Manage Dashboard</h4>
            <div class="section-body">
                <div class="row">
                    <div class="col-lg-3 col-md-6 col-xs-12 dar pro mr-3">
                        <div class="item">
                            <div class="icon">
                                <i class="fa fa-list" aria-hidden="true"></i>
                            </div>
                            <a href="{{route('publication-list')}}">
                                <div class="info">
                                    <h6 class="number">{{ \App\Models\Publication::count() }}</h6>
                                    <p class="type ml-1">Publication</p>
                                </div>
                            </a>

                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-xs-12 dar rev mr-3">
                        <div class="item">
                            <div class="icon">
                                <i class="fas fa-star"></i>
                            </div>
                            <a href="#">
                                <div class="info">
                                    <h6 class="number">{{\App\Models\Category::count()}}</h6>
                                    <p class="type ml-1">Categories</p>
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 dar com mr-3">
                        <div class="item mb-0">
                            <div class="icon">
                                <i class="fas fa-user text-white"></i>
                            </div>
                            <a href="{{route('manage-user')}}">
                                <div class="info">
                                    <h6 class="number">{{\App\Models\User::count()}}</h6>
                                    <p class="type ml-1">Users</p>
                                </div>
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 dar booked">
                        <div class="item mb-0">
                            <div class="icon">
                                <i class="fas fa-download text-white"></i>
                            </div>
                            <div class="info">
                                <h6 class="number">{{\App\Models\Publication::sum('download')}}</h6>
                                <p class="type ml-1">Total Downloads</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
