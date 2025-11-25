@extends('home')

@section('cateContent')

<style>
  
</style>

     <div class = "container py-4 bg-primary">

        {{-- {{ dd($product) }}; --}}
                    <table class="table table-condensed">
                        
                            <thead>
                                <tr>        
                                    <th>SL</th>
                                    <th>Category</th>
                                    <th>Product name</th>
                                    <th>Unit</th>
                                    <th>Price</th>
                                    <th>Balance</th>
                                    <th>Status</th>
                                    <th>Edit</th>
                                    <th>Delete</th>
                                    
                                </tr>       
                            </thead>

                            <tbody>
                                
                                @foreach ($product as $key => $product1)

                                 <tr>
                                    <td>{{$key + 1}}</td>
                                    <td>{{$product1->category}}</td>
                                    <td>{{$product1->productName}}</td>
                                    <td>{{$product1->unit}}</td>
                                    <td>{{$product1->price}}</td>
                                    <td>{{$product1->balance}}</td>
                                    <td>{{$product1->status == 1 ? 'Active' : 'Inactive'}}</td>
                                   
                                    <td><button class="btn p-1 btn-primary color-white">Edit</button></td>
                                    <td><button class="btn p-1 btn-danger">Delete</button></td>
                                </tr>

                                @endforeach

                               
                                  
                            </tbody>
                    </table>

        </div>

@endsection