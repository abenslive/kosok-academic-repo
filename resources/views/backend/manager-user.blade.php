@extends('layout.backend')
@section('title','User Manager')
@section('content')
    <div class="col-lg-9 col-md-12 col-xs-12 royal-add-property-area section_100 pl-0 user-dash2">
        @include('include.backend-mobile-nav')
        <div class="single-add-property">
            @if(isset($edit))
                <h3>Update User</h3>
                @include('include.forms.edit-user')
            @else
                <h3>Add User</h3>
                @include('include.forms.add-user')
            @endif
        </div>
        <div class="dashborad-box">
            <h4 class="title">Manage User</h4>
            <div class="section-body listing-table">
                <div class="table-responsive">
                    <table class="table table-striped">
                        <thead>
                        <tr>
                            <th>Title</th><th>Name</th><th>Phone</th><th>Email</th><th>Role</th><th>Option</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($users as $user)
                            <tr>
                                <td>{{$user->title}}</td>
                                <td>{{$user->name}}</td>
                                <td>{{$user->phone}}</td>
                                <td>{{$user->email}}</td>
                                <td>{{$user->role}}</td>
                                <td class="edit">
                                    <a href="{{route('edit-user',$user->id)}}"><i class="fa fa-pencil text-primary"></i></a>
                                    <a href="{{route('delete-user',$user->id)}}"><i class="fa fa-trash text-danger"></i></a>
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
