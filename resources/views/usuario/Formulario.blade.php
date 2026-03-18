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
<form method ='POST'action="{{ route('usuario.save') }}" >
   @csrf 
   <input type="hidden"  name="id"  value="{{  $usuario->id ?? ''}}">
  </div> 
    <div class="form-group">
    <label for="exampleInputEmail1">Email</label>
    <input type="email" class="form-control" name="email"  value="{{ old('nombre', $usuario->email ?? '')}}">
  </div> 
  <div class="form-group">
    <label for="exampleInputEmail1">Password</label>
    <input type="password" class="form-control" name="password"  value="">
  </div> 
  <div class="form-group">
    <label for="exampleInputEmail1">Rol</label>
    <select name="idrol" id="idrol" class="form-control">
      @foreach ( $roles as $rol )
       <option value="{{ $rol -> id}}">{{ $rol ->nombre }}</option>
    @endforeach
    </select> 
  </div> 
  <input class="btn btn-info" type="submit" name="operacion" value="{{ $operacion }}">
  @if ($operacion === 'Modificar')
  <input class="btn btn-danger"  type="submit" name="operacion" value="Eliminar">
  @endif
</form>
</div>
</div>
    <script src="{{ asset('jquery.slim.min.js') }}"></script>
   <script src="{{ asset('bootstrap.bundle.min.js') }}"></script>
  </body>
</html>