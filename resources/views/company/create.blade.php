@extends('home')

@section('cateContent')

<style>
    .container{
        color: aliceblue;
    }

</style>
<form id="userForm" action="{{ route('company.update', $data->id) }}" method = "POST">

    @csrf
    @method('PUT')
        <div class = "container py-4 bg-primary">

                    <di>
                        <h5>Company Information Entry</h5>
                        <hr>
                    </di>

                    <div class = "row align-items-center mb-4">
                            <div class="col-3 text-center">
                                 <span>Company Name</span>
                            </div>
                            <div class="col-6">
                                 <input class="form-control @error('username') is-invalid @enderror" type="text" name = "companyName" value="{{ $data->cname }}" aria-label="default input example" required>

                                               @error('username')
                                                    <span class="error invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                            </div>

                            <div class="col-3">   
                            </div>
                    </div>

                                        <div class = "row align-items-center mb-4">
                            <div class="col-3 text-center">
                                 <span>Company Address</span>
                            </div>
                            <div class="col-6">
                                 <input class="form-control @error('username') is-invalid @enderror" type="text" name = "address" value="{{ $data->caddress}}" aria-label="default input example" required>

                                               @error('username')
                                                    <span class="error invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                            </div>

                            <div class="col-3">   
                            </div>
                    </div>

                                        <div class = "row align-items-center mb-4">
                            <div class="col-3 text-center">
                                 <span>Company Slogan</span>
                            </div>
                            <div class="col-6">
                                 <input class="form-control @error('username') is-invalid @enderror" type="text" name = "slogan" value="{{ $data->cslogan }}" aria-label="default input example" required>

                                               @error('username')
                                                    <span class="error invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                            </div>

                            <div class="col-3">   
                            </div>
                    </div>


                                        <div class = "row align-items-center mb-4">
                            <div class="col-3 text-center">
                                 <span>Outlet Name</span>
                            </div>
                            <div class="col-6">
                                 <input class="form-control @error('username') is-invalid @enderror" type="text" name = "outletName" value="{{ $data->coutletname }}"  aria-label="default input example" required>

                                               @error('username')
                                                    <span class="error invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                            </div>

                            <div class="col-3">   
                            </div>
                    </div>

                                        <div class = "row align-items-center mb-4">
                            <div class="col-3 text-center">
                                 <span>Contact Number</span>
                            </div>
                            <div class="col-6">
                                 <input class="form-control @error('username') is-invalid @enderror" type="text" name = "contactNum" value="{{ $data->ccontactnum }}"  aria-label="default input example" required>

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
                                 <span>BIN</span>
                            </div>
                            <div class="col-6">
                                 <input class="form-control @error('password') is-invalid @enderror" type="number" name = "bin" value="{{ $data->bin }}"  aria-label="default input example" required>
                                               @error('password')
                                                    <span class="error invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                              </div>

                            <div class="col-3"> 
                                <input type="submit" value = 'submit' class="p-2 "> 
                            </div>
                    </div>



        </div>

</form>



@endsection
