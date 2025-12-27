<?php
use App\Models\CreateCategory;
use App\Models\UnitCreate;
use App\Models\CreateProduct;
 $categories = CreateCategory::all();
 $unit = UnitCreate::all();
 $product = CreateProduct::all();
  $maxPcode = CreateProduct::max('pcode') ?? 100;
  $maxPID = CreateProduct::max('id') ?? 100;
?>

{{-- {{dd($product)}}; --}}



@extends('home')

@section('cateContent')
<form action="{{route('productCreateFT',  $maxPID + 1)}}" method="POST">

  @csrf
    
        <div class = "container py-4 bg-primary">

                    <!-- date name start-->
                    <div class = "row align-items-center pb-3">
                      <div class="col-3 text-center">
                          <span>Entry date</span>
                      </div>
                      <div class="col-6">
                          <input class="form-control" type="date" name="dateDate" placeholder="Enter Date" aria-label="default input example" required>
                      </div> 

                    </div>
                    <!-- date name end-->

                   <!-- outlet start-->

                    <div class = "row align-items-center pb-3">
                      <div class="col-3 text-center">
                          <span>outlet</span>
                      </div>
                      <div class="col-6">
                          <select class="col-12 p-2">
                            <option>All</option>
                          </select>
                      </div> 

                      
                    </div>

                    <!-- outlet end-->

                    <!-- category name start-->

                    <div class = "row align-items-center pb-3">
                      <div class="col-3 text-center">
                          <span>Category Name</span>
                      </div>
                      <div class="col-6">
                          <select class="col-12 p-2" name="categoryId">
                            <option value="">Select</option>
                            @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}">
                              {{ $cat->categoryName }}
                            </option>
                            @endforeach
                          </select>
                      </div> 

                    </div>
                       <!-- category name end-->

                      <!-- product code start-->
                    <div class = "row align-items-center pb-3">
                      <div class="col-3 text-center">
                          <span>Product code</span>
                      </div>
                      <div class="col-6">
                          <input class="form-control" type="text" name="productCode" placeholder="Enter product code" value="{{ $maxPcode + 1}}" aria-label="default input example" readonly required>
                      </div> 

                      
                    </div>

                    <!-- product code end-->

                        <!-- product name start-->
                    <div class = "row align-items-center pb-3">
                      <div class="col-3 text-center">
                          <span>Product name</span>
                      </div>
                      <div class="col-6">
                          <input class="form-control" type="text" name="productName" placeholder="Enter product" aria-label="default input example" required>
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
                            <option>select</option>
                            @foreach ($unit as $key => $unit1)
                            <option>{{$unit1->unitName}}</option>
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
                          <input class="form-control" type="text" name="price" placeholder="Enter Price" aria-label="default input example" required>
                      </div> 
                            <div class= "col-3 text-center">
                          <input type = "submit" value = "submit" class = "p-2">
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