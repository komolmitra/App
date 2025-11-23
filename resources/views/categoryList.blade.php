@extends('home')

@section('cateContent')

<style>
  
</style>

     <div class = "container py-4 bg-primary">

                    <table class="table table-condensed">
                        
                            <thead>
                                <tr>        
                                    <th>SL</th>
                                    <th>Category name</th>
                                    <th>Status</th>
                                    <th>Edit</th>
                                    <th>Delete</th>
                                </tr>       
                            </thead>

                            <tbody>
                                @foreach ($categories as $key => $cat)

                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td>{{ $cat->categoryName }}</td>
                                    <td>{{ $cat->status == 1 ? 'Active' : 'inactive' }}</td>
                                    <td><button class="btn p-1 btn-primary color-white">Edit</button></td>
                                    <td><button class="btn p-1 btn-danger">Delete</button></td>
                                </tr>
                                  @endforeach
                            </tbody>
                    </table>

        </div>

@endsection