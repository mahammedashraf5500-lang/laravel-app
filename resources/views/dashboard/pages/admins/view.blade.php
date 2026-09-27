@extends('dashboard.layout.main')



@section('body')

<a href="{{ route('admin.create') }}" class="btn btn-gradient-primary text-light  mb-2 ">Add New User</a>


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
                          <th> Email </th>
                          <th> Gender </th>
                          <th> Phone </th>
                          <th> City </th>
                          <th> Actions </th>
                        </tr>
                      </thead>
                      <tbody>
                        @foreach ( $admins as $key => $value )
                          <tr>
                          <td> {{ ++$key }} </td>
                          <td> <img src="{{ asset('storage/' . $value->img) }} " alt="Admin Image" > </td>
                          <td> {{ $value->name }} </td>
                          <td> {{ $value->email }} </td>
                          <td> {{ $value->gender }} </td>
                          <td> {{ $value->phone }} </td>
                          <td> {{ $value->city }} </td>
                          <td class="d-flex gap-2"> 
                            <a href="{{route('admin.edit', $value->id) }}" class="btn btn-primary ">Edit</a>

                            <form action="{{route('admin.destroy', $value->id)}}" method="post"">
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