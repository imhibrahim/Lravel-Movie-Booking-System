@extends('Admin.sidebar')

@section('admin')
    

<div class="container">
    <div class="row">
        <div class="col-md-8 offset-3">
            <h1>User Booking History</h1>
            <hr><hr>
            <table class="table">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">Movie name</th>
      <th scope="col">User name</th>
      <th scope="col">Theater Name</th>
      <th scope="col">status</th>
      
    </tr>
  </thead>

  <tbody>
   @foreach ($history as $history)
        <tr>
      <th scope="row">{{$history->id}}</th>
      <th scope="row">{{$history->movie->title}}</th>
      <th scope="row">{{$history->user->name}}</th>
      <th scope="row">{{$history->theater->name}}</th>
   <th>
<form action="{{route('historysave',$history->id)}}" method="post">
    @csrf
    <div class="row">
<div class="col-md-8">
<select name="status"  class="form-select">
<option value="0">pending</option>
<option value="1">Approved</option>
<option value="2">Reject</option>

</select>
</div>

<div class="col-md-4">
    <button class="btn btn-success">Save</button>

</div>

    </div>



</form>

   </th>

  
    
    </tr>
   @endforeach
  
  </tbody>
</table>
        </div>
    </div>
</div>


@endsection