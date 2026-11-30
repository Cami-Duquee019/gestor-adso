<x-app-layout>
    <x-slot name="header"><h2 class="font-semibold text-xl text-gray-800">Crear usuario</h2></x-slot>
    <div class="py-12"><div class="max-w-xl mx-auto sm:px-6 lg:px-8">
        @if($errors->any())<ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>@endif
        <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-4">
            @csrf
            <input type="text" name="name" value="{{ old('name') }}" placeholder="Nombre" required>
            <input type="email" name="email" value="{{ old('email') }}" placeholder="Correo" required>
            <input type="password" name="password" placeholder="Contraseña" required>
            <input type="password" name="password_confirmation" placeholder="Confirmar contraseña" required>
            <select name="role" required>
                <option value="aprendiz">Aprendiz</option><option value="instructor">Instructor</option><option value="admin">Administrador</option>
            </select>
            <button type="submit">Guardar</button>
        </form>
    </div></div>
</x-app-layout>
