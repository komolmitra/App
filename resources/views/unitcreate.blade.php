@extends('home')

@section('cateContent')
<form action="">

    
        <div class = "container py-4 bg-primary">

                    <div class = "row align-items-center">
                      <div class="col-3 text-center">
                          <span>Unit</span>
                      </div>
                      <div class="col-6">
                          <input class="form-control" type="text" placeholder="Enter Unit" aria-label="default input example">
                      </div> 

                      <div class= "col-3 text-center">
                          <input type = "submit" value = "submit" class = "p-2">
                      </div>
                    </div>

        </div>

</form>

@endsection