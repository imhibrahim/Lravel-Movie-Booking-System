@extends('Admin.sidebar')
@section('admin')
    <div class="container">
        <div class="row">
            <div class="col-md-8 offset-4">
                <h1>Insert Categories</h1>
<form action="{{route('insertcat')}}" method="post">
@csrf
<input type="text" placeholder="Category Name" class="form-control mt-5 mb-5" name="catname">
<textarea name="description" class="form-control" placeholder="Descriptipon:"></textarea>
<button class="btn btn-info mt-5">Insert Category</button>
</form>

            </div>
        </div>
    </div>
@endsection