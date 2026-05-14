@extends('Admin.sidebar')
@section('admin')
    <div class="container">
        <div class="row">
            <div class="col-md-8 offset-4">
                <h1>Edit Categories</h1>
<form action="{{route('updatecat',$result->id)}}" method="post">
@csrf
<input type="text" placeholder="Category Name" class="form-control mt-5 mb-5" name="catname"  value="{{$result->catName}}">
<textarea name="description" class="form-control" placeholder="Descriptipon:">
    {{$result->catdesc}}
</textarea>
<button class="btn btn-info mt-5">Update Category</button>
</form>

            </div>
        </div>
    </div>
@endsection