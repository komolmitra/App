<?php
use App\Models\CreateCategory;
use App\Models\UnitCreate;
 $categories = CreateCategory::all();
 $unit = UnitCreate::all();

//  dd($categories);

?>

@extends('home')

@section('cateContent')
<form id="updateForm" action="{{route('product.update', $data['alldata']->id)}}" method="POST">

  @csrf

  @method('PUT')
    
        <div class = "container py-4 bg-primary">

                    <!-- date name start-->
                     <div class = "row align-items-center pb-3">
                      <div class="col-3 text-center">
                          <span>Entry date</span>
                      </div>
                      <div class="col-6">
                          <input class="form-control" type="date" name="dateDate" value="{{\Carbon\Carbon::parse($data['alldata']->entrydate)->format('Y-m-d')}}" aria-label="default input example" required>
                      </div> 

                    </div>
                    <!-- date name end-->

                    <!-- category name start-->

                    <div class = "row align-items-center pb-3">
                      <div class="col-3 text-center">
                          <span>Category Name</span>
                      </div>
                      <div class="col-6">
                          <select class="col-12 p-2" name="categoryName" required>
                            <option value="" required>select</option>
                            @foreach ($categories as  $cat)
                            <option value="{{ $cat->categoryName }}" {{ $cat->categoryName == $data['alldata']->category ? 'selected' : '' }}>{{ $cat->categoryName }}</option>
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
                          <input class="form-control" type="text" name="productName" value="{{$data['alldata']->productName}}" placeholder="Enter product" aria-label="default input example" required>
                      </div> 

                      
                    </div>

                    <!-- product name end-->


                    <!-- category name start-->

                    <div class = "row align-items-center pb-3">
                      <div class="col-3 text-center">
                          <span>Entry unit</span>
                      </div>
                      
                      <div class="col-6">
                          <select class="col-12 p-2" name="unitName" required>
                            <option value = "">select</option>
                            @foreach ($unit as $unit1)
                        <option value="{{$unit1->unitName}}" {{$unit1->unitName == $data['alldata']->unit ? 'selected' : ''}}>{{$unit1->unitName}}</option>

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
                          <input class="form-control" type="number" value="{{$data['alldata']->price}}" name="price" placeholder="Enter Price" aria-label="default input example" required>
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