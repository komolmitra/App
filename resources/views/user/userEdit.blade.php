@extends('home')

@section('cateContent')
<form id="userForm" action="{{ route('user.update', $data->id) }}" method = "POST">

    @csrf
    @method('PUT')
        <div class = "container py-4 bg-primary">

                    <div class = "row align-items-center mb-4">
                            <div class="col-3 text-center">
                                 <span>username</span>
                            </div>
                            <div class="col-6">
                                 <input class="form-control @error('username') is-invalid @enderror" type="text" name = "username" value="{{ $data->name }}" placeholder="Enter username" aria-label="default input example" required>

                                               @error('username')
                                                    <span class="error invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                            </div>

                            <div class="col-3">   
                            </div>
                    </div>


                     <div class = "row align-items-center ">
                            <div class="col-3 text-center">
                                 <span>password</span>
                            </div>
                            <div class="col-6">
                                 <input class="form-control @error('password') is-invalid @enderror" type="number" name = "password" value="{{ $data->password }}" placeholder="Enter password" aria-label="default input example" required>
                                               @error('password')
                                                    <span class="error invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                              </div>

                            <div class="col-3"> 
                                <input type="submit" value = 'update' class="p-2 "> 
                            </div>
                    </div>



        </div>

</form>



@endsection
