@extends('Admin.sidebar')
@section('admin')
    <div class="container">
        <div class="row">
            <div class="col-md-8 offset-4">
                <h1>All SubCategories</h1>
                @if (session('success'))
    <div class="alert alert-success  alert-dismissible fade show" role="alert">
{{session("success")}}
 <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

                <a href="{{route('subcatindex')}}" class="btn btn-success">Insert Data</a>

                <table class="table">
                    <tr>
                        <th>id</th>
                        <th>Name</th>
                        <th>Category Name</th>
                        <th>Action</th>
                    </tr>
                   @if ($alldata->isEmpty())
                       <tr class="text-center">
                        <td>No Category Found.....</td>
                       </tr>
                   @else
                    @foreach ($alldata as $category )
                        <tr>
                            <td>{{$category->id}}</td>
                            <td>{{$category->subcategoryName}}</td>
                            <td>{{$category->category->catName}}</td>
                            <td>
                                <a href="{{route('editsubcat',$category->id)}}">Edit</a> ||| 
                                <a href="{{route('deletesubcat',$category->id)}}">Delete</a>
                            </td>
                            
                        </tr>
                    @endforeach
                       
                   @endif
                </table>
            </div>
        </div>
    </div>
@endsection