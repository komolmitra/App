@extends('home')

@section('cateContent')
<form action="{{ route('unitcreateFt') }}" method = "POST">

    @csrf
        <div class = "container py-4 bg-primary">

                    <div class = "row align-items-center">
                      <div class="col-3 text-center">
                          <span>Entry unit</span>
                      </div>
                      <div class="col-6">
                          <input class="form-control" type="text" name = "unitName" placeholder="Enter Unit" aria-label="default input example">
                      </div> 

                      <div class= "col-3 text-center">
                          <input type = "submit" value = "submit" class = "p-2">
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