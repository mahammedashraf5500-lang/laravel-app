@extends('dashboard.layout.main')



@section('body')


              <div class="col-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">Edit Products</h4>
                    <p class="card-description"> Basic form elements </p>
                    <form class="forms-sample" method="POST" action="{{ route('product.update', $product->id) }}" enctype="multipart/form-data" >
                      @csrf 
                        @method('PUT')
                      <div class="form-group">
                        @error('name')
                          <p class="text-danger">{{ $message }}</p>
                        @enderror
                        <label for="exampleInputName1">Name</label>
                        <input name="name" value="{{$product->name}}" type="text" class="form-control" id="exampleInputName1" placeholder="Name">
                      </div>
                      <div class="form-group">
                        @error('price')
                          <p class="text-danger">{{ $message }}</p>
                        @enderror
                        <label for="exampleInputEmail3">Price</label>
                        <input name="price" value="{{$product->price}}" type="number" class="form-control" id="exampleInputEmail3" placeholder="Price">
                      </div>
                      <div class="form-group">
                        @error('sale')
                          <p class="text-danger">{{ $message }}</p>
                        @enderror
                        <label for="exampleInputPassword4">Sale</label>
                        <input name="sale" value="{{$product->sale}}" type="number" class="form-control" id="exampleInputPassword4" placeholder="Sale">
                      </div>
                      <div class="form-group">
                        @error('cat_id')
                          <p class="text-danger">{{ $message }}</p>
                        @enderror
                        <label for="exampleSelectGender">Category</label>
                        <select name="cat_id" class="form-control" id="exampleSelectGender">
                          <option value="">Select Category</option>
                          @foreach($cats as $cat)
                            <option @selected($product->cat_id == $cat->id) value="{{ $cat->id }}">{{ $cat->name }}</option>
                          @endforeach
                        </select>
                      </div>


                      <div class="form-group">
                        @error('count')
                          <p class="text-danger">{{ $message }}</p>
                        @enderror
                        <label for="exampleInputCity1">Count</label>
                        <input name="count" value="{{$product->count}}" type="number" class="form-control" id="exampleInputCity1" placeholder="Count">
                      </div>

                      <div class="form-group">
                        @error('img')
                          <p class="text-danger">{{ $message }}</p>
                        @enderror
                        @error('img.*')
                          <p class="text-danger">{{ $message }}</p>
                        @enderror
                        <label for="exampleInputCity1">img</label>
                        <input name="img[]" multiple type="file" class="form-control" id="exampleInputCity1" placeholder="Location">
                      </div>



                      <button type="submit" class="btn btn-gradient-primary me-2">Submit</button>
                      <button class="btn btn-light">Cancel</button>
                    </form>
                  </div>
                </div>
              </div>

@endsection