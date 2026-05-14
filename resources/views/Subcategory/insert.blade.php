@extends('Admin.sidebar')
@section('admin')
    <div class="container">
        <div class="row">
            <div class="col-md-6 offset-4">
                <h1>Insert SubCategories</h1>
<form action="{{route('insertsubcat')}}" method="post">
@csrf
<input type="text" placeholder="Category Name" class="form-control mt-5 mb-5" name="Subcatname">
<select name="subcatid" class="form-select">
    <option disabled selected>---Select Any Category---</option>
    @foreach ($data as $category)
        <option value="{{$category->id}}">{{$category->catName}}</option>
    @endforeach
</select>
<button class="btn btn-info mt-5">Insert Category</button>
</form>

            </div>
        </div>
    </div>
@endsection