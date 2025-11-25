@extends('home')

@section('cateContent')
<form action="{{ route('categoryFt') }}" method = "POST">
@csrf
    
        <div class = "container py-4 bg-primary">

                    <div class = "row align-items-center">
                      <div class="col-3 text-center">
                          <span>Category Name</span>
                      </div>
                      <div class="col-6">
                          <input class="form-control" type="text" name="catName" placeholder="Enter Category" aria-label="default input example">
                      </div> 

                      <div class= "col-3 text-center">
                          <input type = "submit" value = "submit" class = "p-2">
                      </div>
                    </div>

        </div>

</form>
@if(session('success'))
    <script>
        alert("{{ session('success') }}");
    </script>
@endif

@endsection