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
                                    <th>Action</th>
                                    
                                </tr>       
                            </thead>

                            <tbody>
                                @foreach ($unitC as $key => $unit)

                                <tr>
                                    <td>{{$key + 1}}</td>
                                    <td>{{$unit->unitName}}</td>
                                    <td>{{$unit->status == 1 ? 'Active' : 'Inactive'}}</td>
                                    <td>
                                        <a href="{{route('unit.edit', $unit->id)}}" class="btn p-1 btn-primary color-white">Edit</a>

                                        <form id="destroyForm" action="{{ route('unit.destroy', $unit->id) }}" method="POST" style="display: inline-block">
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