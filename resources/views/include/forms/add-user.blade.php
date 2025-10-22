<form action="{{route('add-user')}}" method="POST">
    @csrf
    <div class="property-form-group">
        <div class="row">
            <div class="col-lg-6 col-md-12">
                <p>
                    <label for="con-name">Title</label>
                    <select class="form-control" name="title">
                        <option value="Mr">Mr</option>
                        <option value="Mrs">Mrs</option>
                        <option value="Miss">Miss</option>
                        <option value="Dr">Dr</option>
                        <option value="Prof">Prof</option>
                    </select>
                </p>
            </div>
            <div class="col-lg-6 col-md-12">
                <p>
                    <label for="con-user">Name</label>
                    <input type="text" placeholder="Enter Name" id="con-user" name="name">
                </p>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-4 col-md-12">
                <p class="no-mb first">
                    <label for="con-email">Email</label>
                    <input type="email" placeholder="Enter Your Email" id="con-email" name="email">
                </p>
            </div>
            <div class="col-lg-4 col-md-12">
                <p class="no-mb last">
                    <label for="con-phn">Phone</label>
                    <input type="text" placeholder="Enter Your Phone Number" id="con-phn" name="phone">
                </p>
            </div>
            <div class="col-lg-4 col-md-12">
                <p>
                    <label for="con-name">Role</label>

                    <select class="form-control" name="role" name="role">
                        <option value="admin">Admin</option>
                        <option value="author">Author</option>
                    </select>
                </p>
            </div>
        </div>
    </div>
    <div class="add-property-button pt-5">
        <div class="row">
            <div class="col-md-12">
                <div class="prperty-submit-button">
                    <button type="submit">Add User</button>
                </div>
            </div>
        </div>
    </div>
</form>
