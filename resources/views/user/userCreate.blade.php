@extends('home')

@section('cateContent')
<form action="" method = "">

    @csrf
        <div class = "container py-4 bg-primary">

                    <div class = "row align-items-center mb-4">
                            <div class="col-3 text-center">
                                 <span>username</span>
                            </div>
                            <div class="col-6">
                                 <input class="form-control" type="text" name = "username" placeholder="Enter username" aria-label="default input example">
                            </div>

                            <div class="col-3">   
                            </div>
                    </div>


                     <div class = "row align-items-center ">
                            <div class="col-3 text-center">
                                 <span>password</span>
                            </div>
                            <div class="col-6">
                                 <input class="form-control" type="text" name = "password" placeholder="Enter password" aria-label="default input example">
                            </div>

                            <div class="col-3"> 
                                <input type="submit" value = 'create' class="p-2 "> 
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
