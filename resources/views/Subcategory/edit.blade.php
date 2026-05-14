@extends('Admin.sidebar')
@section('admin')
    <div class="container">
        <div class="row">
            <div class="col-md-6 offset-4">
                <h1>Edit SubCategories</h1>
<form action="{{route('updatesubcat',$subcategory->id)}}" method="post">
@csrf
<input type="text" placeholder="Category Name" class="form-control mt-5 mb-5" name="Subcatname" value="{{$subcategory->subcategoryName}}">
<select name="subcatid" class="form-select">
    <option disabled selected>---Select Any Category---</option>
    @foreach ($category as $category)
        <option value="{{$category->id}}" {{$subcategory->cat_id == $category->id ? 'selected' : '' }} >{{$category->catName}}</option>
    @endforeach
</select>
<button class="btn btn-info mt-5">Update Category</button>
</form>

            </div>
        </div>
    </div>
@endsection