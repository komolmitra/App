@extends('home')

@section('cateContent')

<div class="container py-4 bg-primary">

    <table class="table table-condensed">
        <thead>
            <tr>        
                <th>SL</th>
                <th>Category name</th>
                <th>Status</th>
                <th>Action</th>
            </tr>       
        </thead>

        <tbody>
            @foreach ($categories as $key => $cat)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $cat->categoryName }}</td>
                    <td>{{ $cat->status == 1 ? 'Active' : 'Inactive' }}</td>

                    <td>
                        <!-- Edit button -->
                        <a href="{{ route('category.edit', $cat->id) }}" class="btn p-1 btn-primary">
                            Edit
                        </a>

                        <!-- Delete button -->
                        <form action="{{ route('category.destroy', $cat->id) }}" 
                              method="POST"
                              style="display:inline-block;"
                              onsubmit="return confirm('Are you sure want to delete this category?');">

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn p-1 btn-danger" >Delete</button>
                        </form>

                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

</div>

@endsection
