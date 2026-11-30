<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Administración de usuarios</h2></x-slot>

    <div class="py-12"><div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        @if(session('ok'))<div class="mb-4 rounded bg-green-100 p-3">{{ session('ok') }}</div>@endif
        @if(session('error'))<div class="mb-4 rounded bg-red-100 p-3">{{ session('error') }}</div>@endif

        <form method="GET" class="mb-4 flex gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Nombre o correo" class="rounded border">
            <select name="role" class="rounded border">
                <option value="">Todos los roles</option>
                @foreach(['admin','instructor','aprendiz'] as $role)
                    <option value="{{ $role }}" @selected(request('role') === $role)>{{ $role }}</option>
                @endforeach
            </select>
            <button type="submit" class="rounded bg-gray-700 px-4 py-2 text-white">Buscar</button>
            <a href="{{ route('admin.users.create') }}" class="rounded bg-blue-600 px-4 py-2 text-white">Crear usuario</a>
        </form>

        <table class="w-full border bg-white">
            <thead><tr><th>Nombre</th><th>Correo</th><th>Rol</th><th>Acciones</th></tr></thead>
            <tbody>
            @foreach($users as $user)
                <tr>
                    <td>{{ $user->name }}</td><td>{{ $user->email }}</td><td>{{ $user->role }}</td>
                    <td>
                        <a href="{{ route('admin.users.edit', $user) }}">Editar</a>
                        @if(!auth()->user()->is($user))
                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit">Eliminar</button>
                            </form>
                        @else
                            <span>Cuenta actual</span>
                        @endif
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
        <div class="mt-4">{{ $users->links() }}</div>
    </div></div>
</x-app-layout>
