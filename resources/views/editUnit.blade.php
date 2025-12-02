@extends('home')

@section('cateContent')


<form action="{{ route('unit.update', $data['alldata']->id) }}" method = "POST">

    @csrf
    @method('PUT')
        <div class = "container py-4 bg-primary">

                    <div class = "row align-items-center">
                      <div class="col-3 text-center">
                          <span>Entry unit</span>
                      </div>
                      <div class="col-6">
                          <input class="form-control" type="text" name = "unitName" value="{{ $data['alldata']->unitName }}" placeholder="Enter Unit" aria-label="default input example">
                      </div> 

                      <div class= "col-3 text-center">
                          <input type = "submit" value = "Update" class = "p-2">
                      </div>
                    </div>

        </div>

</form>

@if(session('success'))
<script>
    alert("{{session('success')}}")
</script>
@endif

@endsection