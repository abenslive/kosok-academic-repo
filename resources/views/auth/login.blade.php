@extends('layout.app-pages')
@section('title','Login')
@section('content')
    <div id="login">
        <div class="login">
            <form action="/login" method="POST">
                @csrf
                <div class="form-group">
                    <label>Email</label>
                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
                           name="email" value="{{ old('email') }}" required autofocus>
                    @error('email')
                    <span class="text-danger small">{{ $message }}</span>
                    @enderror
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror"
                           name="password" required>
                    @error('password')
                    <span class="text-danger small">{{ $message }}</span>
                    @enderror
                </div>
                <div class="fl-wrap filter-tags clearfix add_bottom_30">
                    <div class="checkboxes float-left">
                        <div class="filter-tags-wrap"><input id="check-b" type="checkbox" name="check">
                            <label for="check-b">Remember me</label>
                        </div>
                    </div>
                    <div class="float-right mt-1"><a href="/forgot-password">Forgot Password?</a></div>
                </div>
                <button type="submit" class="btn_1 rounded full-width">Login</button>
            </form>
        </div>
    </div>
@endsection
