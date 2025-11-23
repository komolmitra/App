@extends('home')

@section('cateContent')
<form action="">

    
        <div class = "container py-4 bg-primary">

                    <!-- date name start-->
                     <div class = "row align-items-center pb-3">
                      <div class="col-3 text-center">
                          <span>Date</span>
                      </div>
                      <div class="col-6">
                          <input class="form-control" type="date" placeholder="Enter Category" aria-label="default input example">
                      </div> 

                    </div>
                    <!-- date name end-->

                    <!-- category name start-->

                    <div class = "row align-items-center pb-3">
                      <div class="col-3 text-center">
                          <span>Category Name</span>
                      </div>
                      <div class="col-6">
                          <input class="form-control" type="text" placeholder="Enter Category" aria-label="default input example">
                      </div> 

                    </div>
                       <!-- category name end-->

                        <!-- product name start-->
                    <div class = "row align-items-center pb-3">
                      <div class="col-3 text-center">
                          <span>Product name</span>
                      </div>
                      <div class="col-6">
                          <input class="form-control" type="text" placeholder="Enter product" aria-label="default input example">
                      </div> 

                      
                    </div>

                    <!-- product name end-->


                    <!-- category name start-->

                    <div class = "row align-items-center pb-3">
                      <div class="col-3 text-center">
                          <span>Unit</span>
                      </div>
                      <div class="col-6">
                          <input class="form-control" type="text" placeholder="Enter Category" aria-label="default input example">
                      </div> 
                            <div class= "col-3 text-center">
                          <input type = "submit" value = "submit" class = "p-2">
                      </div>
                    </div>
                       <!-- category name end-->

        </div>

</form>

@endsection