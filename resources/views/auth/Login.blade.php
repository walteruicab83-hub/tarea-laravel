<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ asset('bootstrap.min.css') }}">
   </head>
  <body>
  <div class="container">
  <div class="col-md-12">
  <form method ='POST' action="{{ route('login.perform') }}" >
   @csrf 
   <input type="hidden"  name="id"  value="{{  $usuario->id ?? ''}}">
  </div> 
    <div class="form-group">
    <label for="exampleInputEmail1">Email</label>
    <input type="email" class="form-control" name="email"  value="">
  </div> 
  <div class="form-group">
    <label for="exampleInputEmail1">Password</label>
    <input type="password" class="form-control" name="password"  value="{{ old('nombre', $usuario->password ?? '')}}">
  </div> 
  <input class="btn btn-info" type="submit" name="operacion" value="inciar sesion">
</form>
</div>
</div>
    <script src="{{ asset('jquery.slim.min.js') }}"></script>
   <script src="{{ asset('bootstrap.bundle.min.js') }}"></script>
  </body>
</html>