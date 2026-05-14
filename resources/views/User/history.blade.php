<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</head>
<body>
  
<div class="container">
  <div class="row">
    <div class="col-md-8 offset-2 text-center">
<h1>Tickets History</h1>

<hr><hr>
<table class="table">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">Movie Image</th>
      <th scope="col">Movie name</th>
      <th scope="col">user Name</th>
      <th scope="col">status</th>
      <th>Download</th>
    </tr>
  </thead>

  <tbody>
   @foreach ($history as $history)
   @php
   $status = ($history->status == 0) 
    ? "<button class='btn btn-outline-warning'>Pending</button>" 
    : "<button class='btn btn-outline-success'>Approved</button>";  
   @endphp


        <tr>
      <th scope="row">{{$history->id}}</th>
      <th scope="row"><img src="{{url('storage/movie/'.$history->movie->image)}}" width="80px" alt=""></th>
      <th scope="row">{{$history->movie->title}}</th>
      <th scope="row">{{$history->user->name}}</th>
      <th scope="row">{!!$status!!}</th>
      <th><a class=" btn btn-dark" href='{{route('pdf',$history->id)}}' {{$history->status==0?'disabled':''}}>Download</a></th>
    </tr>
   @endforeach
  
  </tbody>
</table>
    </div>
  </div>
</div>

</body>
</html>