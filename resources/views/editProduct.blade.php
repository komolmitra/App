<?php
use App\Models\CreateCategory;
use App\Models\UnitCreate;
 $categories = CreateCategory::all();
 $unit = UnitCreate::all();
?>

@extends('home')

@section('cateContent')
<form action="{{route('productCreateFT')}}" method="POST">

  @csrf
    
        <div class = "container py-4 bg-primary">

                    <!-- date name start-->
                     <div class = "row align-items-center pb-3">
                      <div class="col-3 text-center">
                          <span>Entry date</span>
                      </div>
                      <div class="col-6">
                          <input class="form-control" type="date" name="dateDate" value="{{\Carbon\Carbon::parse($data['alldata']->entrydate)->format('Y-m-d')}}" aria-label="default input example">
                      </div> 

                    </div>
                    <!-- date name end-->

                    <!-- category name start-->

                    <div class = "row align-items-center pb-3">
                      <div class="col-3 text-center">
                          <span>Category Name</span>
                      </div>
                      <div class="col-6">
                          <select class="col-12 p-2" name="categoryName">
                            <option>select</option>
                            @foreach ($categories as $key => $cat)
                            <option>{{ $cat->categoryName }}</option>
                            @endforeach
                          </select>
                      </div> 

                    </div>
                       <!-- category name end-->

                        <!-- product name start-->
                    <div class = "row align-items-center pb-3">
                      <div class="col-3 text-center">
                          <span>Product name</span>
                      </div>
                      <div class="col-6">
                          <input class="form-control" type="text" name="productName" value="{{$data['alldata']->productName}}" placeholder="Enter product" aria-label="default input example">
                      </div> 

                      
                    </div>

                    <!-- product name end-->


                    <!-- category name start-->

                    <div class = "row align-items-center pb-3">
                      <div class="col-3 text-center">
                          <span>Entry unit</span>
                      </div>
                      <div class="col-6">
                          <select class="col-12 p-2" name="unitName">
                            <option value = "">select</option>
                            @foreach ($unit as $unit1)
         <option value="{{$unit1->id}}" {{$unit1->id == $data['alldata']->unit ? 'selected' : ''}}>{{$unit1->unitName}}</option>

                            @endforeach
                          </select>
                      </div>
                    </div>
                       <!-- category name end-->


                       <!-- price name start-->

                    <div class = "row align-items-center pb-3">
                      <div class="col-3 text-center">
                          <span>Entry price</span>
                      </div>
                      <div class="col-6">
                          <input class="form-control" type="text" value="{{$data['alldata']->price}}" name="price" placeholder="Enter Price" aria-label="default input example">
                      </div> 
                            <div class= "col-3 text-center">
                          <input type = "submit" value = "update" class = "p-2">
                      </div>
                    </div>
                       <!-- price name end-->

        </div>

</form>

@if(session('success'))

<script>
  alert("{{ session('success') }}");
</script>
@endif

@endsection