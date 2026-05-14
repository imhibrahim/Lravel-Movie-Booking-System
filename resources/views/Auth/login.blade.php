<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="/auth/form.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</head>
<body>
    <div class="form-container">
  <h3 class="form-title">Login Form</h3>

@if (session('success'))
    <div class="alert alert-success" role="alert">
{{session("success")}}
</div>
@endif

@if (session('error'))
    <div class="alert alert-danger" role="alert">
{{session("error")}}
</div>
@endif

<form action="{{route('userlogin')}}" method="post">
    @csrf
    <div class="input-wrap">
    <input type="text" class="input-field" name="mail" value="{{old('mail')}}">
    <label class="input-label">Mail</label>
      @error("mail")
<p style="color: red;">{{$message}}</p>    
    @enderror
  </div>
    <div class="input-wrap">
    <input type="text" class="input-field" name="password" value="{{old('password')}}">
    <label class="input-label">Password</label>
      @error("password")
<p style="color: red;">{{$message}}</p>    
    @enderror
  </div>
  <div class="actions">
    <button class="b-negative">Cancel</button>
    <button class="b-positive">Login</button>
  </div>
</form>
</div>
    

<script src="/auth/form.js"></script>
</body>
</html>