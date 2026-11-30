@extends('layouts.app')

@section('title', 'Aprendices | Gestor ADSO')

@section('content')
    <section class="hero">
        <div class="hero-copy">
            <div class="eyebrow"><span class="eyebrow-dot"></span> Espacio de aprendizaje</div>
            <h1>Personas que <em>hacen</em><br>la diferencia.</h1>
            <p class="hero-description">Un lugar especial para acompañar cada gran camino.</p>
        </div>
        <div class="hero-flower" aria-hidden="true">✿</div>
    </section>

    <div class="toolbar">
        @can('create', \App\Models\Aprendiz::class)
            <a class="button" href="{{ route('aprendices.create') }}"><span aria-hidden="true">＋</span> Nuevo aprendiz</a>
        @endcan

        <form class="search-form" action="{{ route('aprendices.index') }}" method="GET">
            <label for="q">Encuentra a alguien</label>
            <div class="search-field-wrap">
                <span class="search-icon" aria-hidden="true">⌕</span>
                <input
                    id="q"
                    type="search"
                    name="q"
                    value="{{ $q }}"
                    placeholder="Nombre o documento"
                >
            </div>
            <button type="submit">Buscar</button>
            @if ($q !== '')
                <a class="clear-link" href="{{ route('aprendices.index') }}">Limpiar</a>
            @endif
        </form>
    </div>

    <section class="table-card" aria-label="Listado de aprendices">
        <div class="table-scroll">
            <table>
                <thead>
                    <tr>
                        <th scope="col">ID</th>
                        <th scope="col">Aprendiz</th>
                        <th scope="col">Documento</th>
                        <th scope="col">Correo</th>
                        <th scope="col">Ficha</th>
                        <th scope="col">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($aprendices as $aprendiz)
                        <tr>
                            <td class="record-id">#{{ $aprendiz->id }}</td>
                            <td class="person-name">{{ $aprendiz->nombre }}</td>
                            <td>{{ $aprendiz->documento }}</td>
                            <td class="email-cell">{{ $aprendiz->correo }}</td>
                            <td><span class="tag">{{ $aprendiz->ficha_id ?? 'Sin ficha' }}</span></td>
                            <td>
                                <div class="actions">
                                    @can('update', $aprendiz)
                                        <a class="action-link" href="{{ route('aprendices.edit', $aprendiz) }}">Editar</a>
                                    @endcan
                                    @can('delete', $aprendiz)
                                        <form
                                            action="{{ route('aprendices.destroy', $aprendiz) }}"
                                            method="POST"
                                            onsubmit="return confirm('¿Eliminar este aprendiz?')"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="danger-button">Eliminar</button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="empty-state">
                                    <div class="empty-icon" aria-hidden="true">✿</div>
                                    <strong>{{ $q !== '' ? 'No encontramos coincidencias' : 'Tu lista empieza aquí' }}</strong>
                                    <p>{{ $q !== '' ? 'Prueba con otro nombre o número de documento.' : 'Cuando registres aprendices, aparecerán en este espacio.' }}</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($aprendices->hasPages())
            @php
                $currentPage = $aprendices->currentPage();
                $lastPage = $aprendices->lastPage();
                $startPage = max(1, $currentPage - 2);
                $endPage = min($lastPage, $currentPage + 2);
            @endphp
            <div class="pagination">
                <nav aria-label="Paginación">
                    @if ($startPage > 1)
                        <a href="{{ $aprendices->url(1) }}" aria-label="Ir a la página 1">1</a>
                        @if ($startPage > 2)
                            <span class="pagination-ellipsis" aria-hidden="true">…</span>
                        @endif
                    @endif
                    @foreach ($aprendices->getUrlRange($startPage, $endPage) as $page => $url)
                        @if ($page === $currentPage)
                            <span aria-current="page"><span>{{ $page }}</span></span>
                        @else
                            <a href="{{ $url }}" aria-label="Ir a la página {{ $page }}">{{ $page }}</a>
                        @endif
                    @endforeach
                    @if ($endPage < $lastPage)
                        @if ($endPage < $lastPage - 1)
                            <span class="pagination-ellipsis" aria-hidden="true">…</span>
                        @endif
                        <a href="{{ $aprendices->url($lastPage) }}" aria-label="Ir a la página {{ $lastPage }}">{{ $lastPage }}</a>
                    @endif
                </nav>
            </div>
        @endif
    </section>
@endsection
