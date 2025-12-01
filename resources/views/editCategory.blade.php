@extends('home')

@section('cateContent')
<form id = "categoryForm" action="{{ route('category.update', ($data['category'])->id) }}" method = "POST">
@csrf
@method('PUT')



    
                <div class = "container py-4 bg-primary">

                    <div class = "row align-items-center">
                      <div class="col-3 text-center">
                          <span>Category Name</span>
                      </div>
                      <div class="col-6">
                          <input class="form-control" type="text" name="catName" value="{{ ($data['category'])->categoryName}}"  aria-label="default input example">
                      </div> 

                      <div class= "col-3 text-center">
                          <input type = "submit" value = "Update" class = "p-2">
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