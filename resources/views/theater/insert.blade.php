<div>
    <!-- Let all your things have their places; let each part of your business have its time. - Benjamin Franklin -->
</div>
@extends('Admin.sidebar')
@section('admin')
    <div class="container">
        <div class="row">
            <div class="col-md-8 offset-4">
                <h1>Insert Categories</h1>
<form action="{{route('thearterinsert')}}" method="post">
@csrf
<input type="text" placeholder="Name" class="form-control mt-5 mb-5" name="name">
<input type="text" placeholder="Location" class="form-control mt-5 mb-5" name="location">
<input type="text" placeholder="City Name" class="form-control mt-5 mb-5" name="city">
<input type="number" placeholder="Screen" class="form-control mt-5 mb-5" name="screen">

<button class="btn btn-info mt-5">Insert theater</button>
</form>

            </div>
        </div>
    </div>
@endsection