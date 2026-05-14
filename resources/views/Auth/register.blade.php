<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="/auth/form.css">
</head>
<body>
    <div class="form-container">
  <h3 class="form-title">Register Formulary</h3>
<form action="{{route('userregister')}}" method="post">
    @csrf
      <div class="input-wrap">
    <input type="text" class="input-field" name="name" value="{{old('name')}}">
    <label class="input-label">User name</label>
    @error("name")
<p style="color: red;">{{$message}}</p>    
    @enderror
  </div>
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
    <button class="b-positive">Register</button>
  </div>
</form>
</div>
    

<script src="/auth/form.js"></script>
</body>
</html>