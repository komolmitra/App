@extends('home')

@section('cateContent')

{{-- {{ dd($data) }} --}}



<style>
    .container{
        color: aliceblue;
    }

    .scollable{
        overflow-y: auto;
    }

</style>
<form id="outletForm" action="{{ route('outlet.update', $data->id) }}" method = "POST">

    @csrf
    @method('PUT')
        <div class = "container py-4 bg-primary scollable">

                    <div>
                        <h5>Outlet Information Entry</h5>
                        <hr>
                    </div>

                        <div class = "row align-items-center mb-4">
                        
                            <div class="col-3 text-center">
                                 <span>Date</span>
                            </div>
                            <div class="col-6">
                                 <input class="form-control @error('date') is-invalid @enderror" type="date" name = "date" value="{{ $data->entrydate }}" aria-label="default input example" required>

                                               @error('date')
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
                                 <input class="form-control @error('outletName') is-invalid @enderror" type="text" name = "outletName" placeholder="Enter outlet name" value="{{ $data->outletname }}" aria-label="default input example" required>

                                               @error('outletName')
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
                                 <span>Short Name</span>
                            </div>
                            <div class="col-6">
                                 <input class="form-control @error('shortname') is-invalid @enderror" type="text" name = "shortName" placeholder="Enter short name" value="{{ $data->shortname }}"  aria-label="default input example" required>

                                               @error('shortname')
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
                                 <span>Outlet Code</span>
                            </div>

                            

                            <div class="col-6">
                                 <input class="form-control @error('outletCode') is-invalid @enderror" type="number" name = "outletCode" value="{{ $data->outletcode }}" placeholder="Enter outlet code" aria-label="default input example" required readonly>

                                               @error('outletCode')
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
                                 <span>Outlet Address</span>
                            </div>
                            <div class="col-6">
                                 <input class="form-control @error('address') is-invalid @enderror" type="text" name = "address" placeholder="Enter outlet address"  value="{{ $data->address }}" aria-label="default input example" required>

                                               @error('address')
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
                                 <span>Manager Name</span>
                            </div>
                            <div class="col-6">
                                 <input class="form-control @error('managerName') is-invalid @enderror" type="text" name = "managerName" placeholder="Enter manager name" value="{{ $data->managername }}" aria-label="default input example" required>

                                               @error('managerName')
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
                                 <span>Manager Phone</span>
                            </div>
                            <div class="col-6">
                                 <input class="form-control @error('managerPhone') is-invalid @enderror" type="number" name = "managerPhone" placeholder="Enter manage phone" value="{{ $data->managerphone }}" aria-label="default input example" required>

                                               @error('managerPhone')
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
                                 <span>Head Office Phone </span>
                            </div>
                            <div class="col-6">
                                 <input class="form-control @error('headofficeCN') is-invalid @enderror" type="number" name = "headofficeCN" placeholder="Enter headoffice phone" value="{{ $data->headofficephone }}" aria-label="default input example" required>

                                               @error('headofficeCN')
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
                                 <span>Status</span>
                            </div>

                            <div class="col-6">
                                <select class="col-12 p-2" name="status">
                                    <option>Yes</option>
                                    <option>No</option>
                                </select>
                            </div>


                            <div class="col-3"> 
                                <input type="submit" value = 'update' class="p-2 "> 
                            </div>
                    </div>



        </div>

</form>



@endsection
