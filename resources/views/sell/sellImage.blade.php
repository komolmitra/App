@extends('home')

@section('cateContent')

<style>
    .full-height{
        height: 90.5vh;
    }

    .TP{
        height: 85%;
         
    }

    .BT{
        height: 15%;
        background-color: beige;
    }
    .scrollable{
        height:100%;
        overflow-y: auto;
    }
</style>
<form action="{{ route('categoryFt') }}" method = "POST">
@csrf
    
        <div class = "bg-primary d-flex  full-height">

            <div class="categoryPart col-2 bg-primary">

                    <div class="categoryPartTop TP">
                        <h1>komol</h1>
                    </div>

                    <div class="categoryPartBottom BT">
                        
                    </div>

            
            </div>

            <div class="productDisplayPart col-6 bg-secondary">

                    <div class="pdPartTop TP">
                        <h1>pending</h1>
                    </div>

                    <div class="pdPartBottom BT">
                        
                    </div>
            </div>

            <div class="cardPart col-4 bg-primary">

                    <div class="cardPartTop TP">
                        <h1>pending</h1>
                    </div>

                    <div class="cardPartBottom BT">
                        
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