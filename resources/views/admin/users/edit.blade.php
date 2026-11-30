<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Editar usuario</h2></x-slot>
    <div class="py-12"><div class="max-w-xl mx-auto sm:px-6 lg:px-8">
        @if($errors->any())<ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>@endif
        <form method="POST" action="{{ route('admin.users.update', $user) }}" class="space-y-4">
            @csrf @method('PUT')
            <input type="text" name="name" value="{{ old('name', $user->name) }}" required>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" required>
            <input type="password" name="password" placeholder="Nueva contraseña (opcional)">
            <input type="password" name="password_confirmation" placeholder="Confirmar contraseña">
            <select name="role" required>
                @foreach(['admin','instructor','aprendiz'] as $role)
                    <option value="{{ $role }}" @selected(old('role', $user->role) === $role)>{{ $role }}</option>
                @endforeach
            </select>
            <button type="submit">Guardar cambios</button>
        </form>
    </div></div>
</x-app-layout>
