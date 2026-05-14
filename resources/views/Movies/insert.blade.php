@extends('Admin.sidebar')

@section('admin')
    
<div class="container">
    <div class="row">
        <div class="col-md-8 text-center offset-3">
            <h1>Insert Movie</h1>
<form action="{{route('insertmovie')}}" method="post" enctype="multipart/form-data">
    @csrf
    <div class="row">

    <div class="col-md-6 mt-3"> <input type="text" placeholder="Movie Name" name="name" class="form-control"></div>
    <div class="col-md-6 mt-3"> <input type="number" placeholder="Movie Duration" name="duration" class="form-control"></div>
    <div class="col-md-6 mt-3"> <input type="date" placeholder="Movie Duration" name="date" class="form-control"></div>
    <div class="col-md-6 mt-3">
<select name="language" class="form-select">
    <option> Select Languge</option>
    <option value="Urdu">Urdu</option>
    <option value="English">English</option>
    <option value="Panjabi">Panjabi</option>
</select>
        </div>

        <div class="col-md-3 mt-3">
            <input type="file" name="pic" class="form-control">
        </div>
        <div class="col-md-3 mt-3">
            <select name="cat_id" class="form-select">
    <option> Select Category</option>
   @foreach ($category as $category )
       <option value="{{$category->id}}">{{$category->catName}}</option>
   @endforeach
   
</select>
        </div>
        <div class="col-md-3 mt-3">
            <select name="subcat_id" class="form-select">
    <option> Select Subcategory</option>
    @foreach ($subcategory as $subcategory )
       <option value="{{$subcategory->id}}">{{$subcategory->subcategoryName}}</option>
   @endforeach
</select>
        </div>

        <div class="col-md-3"></div>
        <div class="col-md-6 mt-4">
<textarea name="desc" class="form-control" placeholder="Description :"></textarea>

        </div>
        <div class="col-md-3"></div>

       

    </div>
    <button class="btn btn-info mt-5">Upload Movie</button>
</form>

        </div>
    </div>
</div>


@endsection