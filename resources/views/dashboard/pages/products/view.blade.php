@extends('dashboard.layout.main')



@section('body')

<a href="{{ route('product.create') }}" class="btn btn-gradient-primary text-light  mb-2 ">Add New Product</a>


                  <div class="col-lg-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                    <h4 class="card-title">Inverse table</h4>
                    <p class="card-description"> Add class <code>.table-dark</code>
                    </p>
                    <table class="table table-dark">
                      <thead>
                        <tr>
                          <th> # </th>
                          <th> Img</th>
                          <th> Name </th>
                          <th> Price </th>
                          <th> Sale </th>
                          <th> Category </th>
                          <th> Actions </th>
                        </tr>
                      </thead>
                      <tbody>
                        @foreach ( $products as $key => $value )
                          <tr>
                          <td> {{ ++$key }} </td>
                            <td>
                                @foreach ($value->images as $key => $img)
                                <img width="50" src="{{ asset('storage/' . $img->img) }}" alt="">
                                @endforeach
                            </td>
                          <td> {{ $value->name }} </td>
                          <td> {{ $value->price }} </td>
                          <td> {{ $value->sale }} </td>  
                          <td> {{ $value->count }} </td>

                          <td> {{ $value['cat']['name'] }} </td>
                          <td class="d-flex gap-2"> 
                            <a href="{{route('product.edit', $value->id) }}" class="btn btn-primary ">Edit</a>

                            <form action="{{route('product.destroy', $value->id)}}" method="post">
                              @csrf
                              @method('delete')
                              <button class="btn btn-danger">Delete</button>
                            </form>
                          </td>
                        </tr>
                        @endforeach


                        
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
@endsection