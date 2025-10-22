@extends('layout.backend')
@section('title','Publication list')
@section('content')
    <div class="col-lg-9 col-md-12 col-xs-12 royal-add-property-area section_100 pl-0 user-dash2">
        @include('include.backend-mobile-nav')
        <div class="single-add-property">
            @if(isset($edit))
                <h3>Update Publication</h3>
                @include('include.forms.edit-publication')
            @else
                <h3>Add Publication</h3>
                @include('include.forms.add-publication')
            @endif
        </div>
        <div class="dashborad-box">
            <h4 class="title">Manage Publications</h4>
            <div class="section-body listing-table">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                        <tr>
                            <th>Title</th><th>Author</th><th>Date</th><th>Category</th><th>Download</th><th>Option</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($publications as $publication)
                            <tr>
                                <td>{{$publication->title}}</td>
                                <td>{{$publication->user->name}}</td>
                                <td>{{date('F-m-Y',strtotime($publication->created_at))}}</td>
                                <td>{{$publication->category->name}}</td>
                                <td>{{$publication->download}}</td>
                                <td class="edit">
                                    <a href="{{$publication->url}}" target="_blank" ><i class="fa fa-eye text-info"></i></a>
                                    <a href="{{route('edit-publication',$publication->id)}}"><i class="fa fa-pencil text-primary"></i></a>
                                    <a href="{{route('delete-publication',$publication->id)}}"><i class="fa fa-trash text-danger"></i></a>
                                </td>
                            </tr>
                        @endforeach

                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
