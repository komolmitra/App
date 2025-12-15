@extends('home')

@section('cateContent')

<style>
  
</style>

     <div class = "container py-4 bg-primary">

        {{-- {{ dd($product) }}; --}}
                    <table class="table table-condensed table-striped table-bordered">
                        
                            <thead>
                                <tr>        
                                    <th>SL</th>
                                    <th>entrydate</th>
                                    <th>outletname</th>
                                    <th>shortname</th>
                                    <th>outletcode</th>
                                    <th>address</th>
                                    <th>managername</th>
                                    <th>managerphone</th>
                                    <th>headofficephone</th>
                                    <th>Action</th>
                                    
                                    
                                </tr>       
                            </thead>

                            <tbody>
                                
                                @foreach ($data as $key => $v)

                                 <tr>
                                    <td>{{$key + 1}}</td>
                                    <td>{{$v->entrydate}}</td>
                                    <td>{{$v->outletname}}</td>
                                    <td>{{$v->shortname}}</td>
                                    <td>{{$v->outletcode}}</td>
                                    <td>{{$v->address}}</td>
                                    <td>{{$v->managername}}</td>
                                    <td>{{$v->managerphone}}</td>
                                    <td>{{$v->headofficephone}}</td>
                                    
                                   
                                    <td>
                                        <a href="{{route('outlet.edit', $v->id)}}" class="btn p-1 btn-primary color-white">Edit</a>

                                        <form id="outletForm" action="{{route('outlet.destroy', $v->id)}}" method ='POST' style="display:inline-block">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn p-1 btn-danger">Delete</button>
                                        </form>
                                        
                                    </td>
                                    
                                </tr>

                                @endforeach

                               
                                  
                            </tbody>
                    </table>

        </div>

@endsection
