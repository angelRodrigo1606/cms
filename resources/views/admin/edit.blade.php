<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Administrador</title>
</head>
<body>
    <h2>Editar H1 de la página principal</h2>

    @if(session('status'))
        <div style="color:green">{{ session('status') }}</div>
    @endif

    @if($errors->any())
        <div style="color:red">
            <ul>
                @foreach($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.update') }}">
        @csrf
        <label for="home_h1">Texto H1</label><br>
        <input id="home_h1" name="home_h1" type="text" value="{{ old('home_h1', $h1) }}" style="width:400px"><br><br>
        <button type="submit">Guardar</button>
    </form>

    <p><a href="{{ route('home') }}">Volver a la página principal</a></p>
</body>
</html>
