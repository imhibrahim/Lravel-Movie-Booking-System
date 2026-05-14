@extends('Admin.sidebar')

@section('admin')
    
<div class="container">
    <div class="row">
        <div class="col-md-8 text-center offset-3">
            <h1>Edit Movie</h1>
<form action="{{route('updatemovie',$movie->id)}}" method="post" enctype="multipart/form-data">
    @csrf
    <div class="row">

    <div class="col-md-6 mt-3"> <input type="text" placeholder="Movie Name" value="{{$movie->title}}" name="name" class="form-control"></div>
    <div class="col-md-6 mt-3"> <input type="number" placeholder="Movie Duration" value="{{$movie->duration}}" name="duration" class="form-control"></div>
    <div class="col-md-6 mt-3"> <input type="date" placeholder="Movie date" value="{{$movie->release_date}}" name="date" class="form-control"></div>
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
            <img  src="{{url('storage/movie/'.$movie->image)}}" width="80px" height="80px"  alt="">
        </div>
        <div class="col-md-3 mt-3">
            <select name="cat_id" class="form-select">
    <option> Select Category</option>
   @foreach ($category as $category )
       <option value="{{$category->id}}" {{$category->id == $movie->cat_id ? 'selected' : '' }}>{{$category->catName}}</option>
   @endforeach
   
</select>
        </div>
        <div class="col-md-3 mt-3">
            <select name="subcat_id" class="form-select">
    <option> Select Subcategory</option>
    @foreach ($subcategory as $subcategory )
       <option value="{{$subcategory->id}}" {{$movie->subcat_id == $subcategory->id ? 'selected' : '' }}>{{$subcategory->subcategoryName}}</option>
   @endforeach
</select>
        </div>

        <div class="col-md-3"></div>
        <div class="col-md-6 mt-4">
<textarea name="desc" class="form-control" placeholder="Description :">
    {{$movie->description}}
</textarea>

        </div>
        <div class="col-md-3"></div>

       

    </div>
    <button class="btn btn-info mt-5">Upload Movie</button>
</form>

        </div>
    </div>
</div>


@endsection