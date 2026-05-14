@extends('Admin.sidebar')
@section('admin')
    <div class="container">
        <div class="row">
            <div class="col-md-8 offset-4">
                <h1>All Categories</h1>
                @if (session('success'))
    <div class="alert alert-success" role="alert">
{{session("success")}}
</div>
@endif

                <a href="{{route('insertcatform')}}" class="btn btn-success">Insert Data</a>

                <table class="table">
                    <tr>
                        <th>id</th>
                        <th>Name</th>
                        <th>Description</th>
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
                            <td>{{$category->catName}}</td>
                            <td>{{$category->catdesc}}</td>
                            <td>
                                <a href="{{route('editcat',$category->id)}}">Edit</a> ||| 
                                <a href="{{route('deletecat',$category->id)}}">Delete</a>
                            </td>
                            
                        </tr>
                    @endforeach
                       
                   @endif
                </table>
            </div>
        </div>
    </div>
@endsection