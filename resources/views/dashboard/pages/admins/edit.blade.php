@extends('dashboard.layout.main')



@section('body')


              <div class="col-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">Edit User</h4>
                    <p class="card-description"> Basic form elements </p>
                    <form class="forms-sample" method="POST" action="{{ route('admin.update', $admin->id) }}" enctype="multipart/form-data" >
                      @csrf 
                      @method('put ')
                      <div class="form-group">
                        @error('name')
                          <p class="text-danger">{{ $message }}</p>
                        @enderror
                        <label for="exampleInputName1">Name</label>
                        <input name="name" value="{{$admin->name}}" type="text" class="form-control" id="exampleInputName1" placeholder="Name">
                      </div>
                      <div class="form-group">
                        @error('email')
                          <p class="text-danger">{{ $message }}</p>
                        @enderror
                        <label for="exampleInputEmail3">Email address</label>
                        <input name="email" value="{{$admin->email}}" type="email" class="form-control" id="exampleInputEmail3" placeholder="Email">
                      </div>

                      <div class="form-group">
                        @error('gender')
                          <p class="text-danger">{{ $message }}</p>
                        @enderror
                        <label for="exampleSelectGender">Gender</label>
                        <select name="gender" class="form-control" id="exampleSelectGender">
                          <option @selected($admin->gender == 'Male') value="Male">Male</option>
                          <option @selected($admin->gender == 'Female') value="Female">Female</option>
                        </select>
                      </div>

                      <div class="form-group">
                        @error('phone')
                          <p class="text-danger">{{ $message }}</p>
                        @enderror
                        <label for="exampleInputCity1">Phone</label>
                        <input name="phone" value="{{$admin->phone}}" type="text" class="form-control" id="exampleInputCity1" placeholder="Phone">
                      </div>

                      <div class="form-group">
                        @error('city')
                          <p class="text-danger">{{ $message }}</p>
                        @enderror
                        <label for="exampleInputCity1">City</label>
                        <input name="city" value="{{$admin->city}}" type="text" class="form-control" id="exampleInputCity1" placeholder="Location">
                      </div>

                      <div class="form-group">
                        @error('img')
                          <p class="text-danger">{{ $message }}</p>
                        @enderror
                        <label for="exampleInputCity1">img</label>
                        <input name="img" type="file" class="form-control" id="exampleInputCity1" placeholder="Location">
                      </div>



                      <button type="submit" class="btn btn-gradient-primary me-2">Submit</button>
                      <button class="btn btn-light">Cancel</button>
                    </form>
                  </div>
                </div>
              </div>

@endsection