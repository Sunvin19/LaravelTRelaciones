<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuario</title>
</head>

<body>
    {{--     Relación 1 a 1
<h1>Usuario</h1>
    <div>
        <h2>{{ $user->name }}</h2>
        <p>Email: {{ $user->email }}</p>
        <p>Prefijo: {{ $user->phone->prefix ?? 'No disponible' }}</p>
        <p>Teléfono: {{ $user->phone->number ?? 'No disponible' }}</p>
        <p>Direccion: {{ $user->adress->adress ?? 'No disponible'}}</p>
    </div> 
    --}}
    <h1>Detalles del Usuario</h1>
    <h2>{{ $user->name }}</h2>
    <p>Email: {{ $user->email }}</p>
    @forelse($user->phones as $phone)
        <h3>Teléfono: {{ $loop->index+1 }} </h3>
        <p>Teléfono: {{ $phone->number }}</p>
        <p>Prefijo: {{ $phone->prefix }}</p>
    @empty
        <p>No hay teléfonos disponibles.</p>
    @endforelse
    @forelse($user->adresses as $adress)
        <h3>Localización: {{ $loop->index+1 }} </h3>
        <p>Direccion: {{ $adress->adress }}</p>
    @empty
        <p>No hay direcciones disponibles.</p>
    @endforelse
</body>

</html>
