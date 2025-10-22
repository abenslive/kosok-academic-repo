<form action="{{route('update-publication',$edit->id)}}" method="POST" enctype="multipart/form-data">
    @method('PUT')
    @csrf
    @if($errors->any())
        @foreach ($errors->all() as $error)
            <div class="alert alert-danger">{{ $error }}</div>
        @endforeach
    @endif
    @csrf
    <div class="property-form-group">
        <div class="row">
            <div class="col-lg-12 col-md-12">
                <p>
                    <label for="con-name">Title</label>
                    <input type="text" class="form-control" name="title" value="{{old('title',$edit->title)}}" />
                </p>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-6 col-md-12">
                <p>
                    <label for="con-name">Date of publication</label>
                    <input type="date" class="form-control" name="dop" value="{{old('dop',$edit->dop)}}" />
                </p>
            </div>
            <div class="col-lg-6 col-md-12">
                <p>
                    <label for="con-name">Publication File</label>
                    <input type="file" class="form-control" name="paper" />
                </p>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-6 col-md-12">
                <p>
                    <label for="con-name">Category</label>

                    <select class="form-control" name="category_id">
                        <option value="admin">Select Category</option>
                        @foreach(\Illuminate\Support\Facades\DB::table('categories')->get() as $category)
                            <option value="{{$category->id}}" {{$category->id == $edit->category_id ? 'selected':''}} >{{$category->name}}</option>
                        @endforeach
                    </select>
                </p>
            </div>
            <div class="col-lg-6 col-md-12">
                <p>
                    <label for="con-name">Author</label>

                    <select class="form-control" name="author_id">
                        <option value="">Select Author</option>
                        @foreach(\Illuminate\Support\Facades\DB::table('users')->where('role', 'author')->get() as $author)
                            <option value="{{$author->id}}" {{$author->id == $edit->user_id ? 'selected':''}} >{{$author->name}}</option>
                        @endforeach

                    </select>
                </p>
            </div>
        </div>
    </div>
    <div class="add-property-button pt-5">
        <div class="row">
            <div class="col-md-12">
                <div class="prperty-submit-button">
                    <button type="submit">Update Publication</button>
                </div>
            </div>
        </div>
    </div>
</form>
