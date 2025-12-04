@extends('home')

@section('cateContent')



<style>
  
</style>

     <div class = "container py-4 bg-primary">

                    <table class="table table-condensed">
                        
                            <thead>
                                <tr>        
                                    <th>SL</th>
                                    <th>username</th>
                                    <th>password</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                    
                                </tr>       
                            </thead>

                            <tbody>
                                @foreach ($data as $user)

                                <tr>
                                    <td>{{$loop->iteration}}</td>
                                    <td>{{$user->name}}</td>
                                    <td>{{$user->password}}</td>
                                    <td>{{$user->status == 1 ? 'Active' : 'Inactive'}}</td>
                                    <td>
                                        <a href="{{route('user.edit', $user->id)}}" class="btn p-1 btn-primary color-white">Edit</a>

                                        <form id="userForm" action="{{ route('user.destroy', $user->id) }}" method="POST" style="display: inline-block">
                                            @csrf
                                            @method('DELETE')
                                           <button type="submit" class="btn p-1 btn-danger">Delete</button>
                                        </form>
                                </td>
                                </tr>
                                  @endforeach
                            </tbody>
                    </table>

        </div>

@endsection