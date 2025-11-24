@extends('home')

@section('cateContent')

<style>
  
</style>

     <div class = "container py-4 bg-primary">

                    <table class="table table-condensed">
                        
                            <thead>
                                <tr>        
                                    <th>SL</th>
                                    <th>Unit</th>
                                    <th>Status</th>
                                    <th>Edit</th>
                                    <th>Delete</th>
                                </tr>       
                            </thead>

                            <tbody>
                                @foreach ($unitC as $key => $unit)

                                <tr>
                                    <td>{{$key + 1}}</td>
                                    <td>{{$unit->unitName}}</td>
                                    <td>{{$unit->status == 1 ? 'Active' : 'Inactive'}}</td>
                                    <td><button class="btn p-1 btn-primary color-white">Edit</button></td>
                                    <td><button class="btn p-1 btn-danger">Delete</button></td>
                                </tr>
                                  @endforeach
                            </tbody>
                    </table>

        </div>

@endsection