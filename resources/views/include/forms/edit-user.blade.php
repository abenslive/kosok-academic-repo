<form action="{{route('update-user',$edit->id)}}" method="POST">
    @method('PUT')
    @csrf
    <div class="property-form-group">
        <div class="row">
            <div class="col-lg-6 col-md-12">
                <p>
                    <label for="con-name">Title</label>
                    <select class="form-control" name="title">
                        <option {{$edit->role=="Mr" ? 'selected':''}} value="Mr">Mr</option>
                        <option {{$edit->role=="Mrs" ? 'selected':''}} value="Mrs">Mrs</option>
                        <option {{$edit->role=="Miss" ? 'selected':''}} value="Miss">Miss</option>
                        <option {{$edit->role=="Dr" ? 'selected':''}} value="Dr">Dr</option>
                        <option {{$edit->role=="Prof" ? 'selected':''}} value="Prof">Prof</option>
                    </select>
                </p>
            </div>
            <div class="col-lg-6 col-md-12">
                <p>
                    <label for="con-user">Name</label>
                    <input type="text" value="{{$edit->name}}" id="con-user" name="name">
                </p>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-4 col-md-12">
                <p class="no-mb first">
                    <label for="con-email">Email</label>
                    <input type="email" value="{{old('email',$edit->email)}}" id="con-email" name="email">
                </p>
            </div>
            <div class="col-lg-4 col-md-12">
                <p class="no-mb last">
                    <label for="con-phn">Phone</label>
                    <input type="text" value="{{old('phone',$edit->phone)}}" id="con-phn" name="phone">
                </p>
            </div>
            <div class="col-lg-4 col-md-12">
                <p>
                    <label for="con-name">Role</label>

                    <select class="form-control" name="role" name="role">
                        <option {{$edit->role=="admin" ? 'selected':''}} value="admin">Admin</option>
                        <option {{$edit->role=="author" ? 'selected':''}} value="author">Author</option>
                    </select>
                </p>
            </div>
        </div>
    </div>
    <div class="add-property-button pt-5">
        <div class="row">
            <div class="col-md-12">
                <div class="prperty-submit-button">
                    <button type="submit">Update User</button>
                </div>
            </div>
        </div>
    </div>
</form>
