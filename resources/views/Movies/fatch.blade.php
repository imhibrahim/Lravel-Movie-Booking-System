@extends('Admin.sidebar')
@section('admin')
    <div class="container">
        <div class="row">
            <div class="col-md-8 offset-2">
                <h1>All Movies</h1>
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
                        <th>Description</th>
                        <th>Duration</th>
                        <th>Release Date</th>
                        <th>Language</th>
                        <th>Category</th>
                        <th>SubCategory</th>
                        <th>Pic</th>
                        <th>Action</th>
                    </tr>
                   @if ($allmovies->isEmpty())
                       <tr class="text-center">
                        <td>No Movies Found.....</td>
                       </tr>
                   @else
                    @foreach ($allmovies as $allmovies )
                        <tr>
                            <td>{{$allmovies->id}}</td>
                            <td>{{$allmovies->title}}</td>
                            <td>{{$allmovies->description}}</td>
                            <td>{{$allmovies->duration}}</td>
                            <td>{{$allmovies->release_date}}</td>
                            <td>{{$allmovies->language}}</td>
                            <td>{{$allmovies->category->catName}}</td>
                            <td>{{$allmovies->subcategory->subcategoryName}}</td>
                            <td><img src="{{url('storage/movie/'.$allmovies->image)}}" width="80px" height="80px" alt=""></td>
                            
                            <td>

                            <a href="{{route('editmovie',$allmovies->id)}}">Edit </a>
                              
                            </td>
                            
                        </tr>
                    @endforeach
                       
                   @endif
                </table>
            </div>
        </div>
    </div>
@endsection