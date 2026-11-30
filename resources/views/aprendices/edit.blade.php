@extends('layouts.app')

@section('title', 'Editar aprendiz | Gestor ADSO')

@section('content')
    <section class="hero">
        <div class="hero-copy">
            <div class="eyebrow"><span class="eyebrow-dot"></span> Cada detalle cuenta</div>
            <h1>Cuidemos su<br><em>información.</em></h1>
            <p class="hero-description">Actualiza los datos de {{ $aprendiz->nombre }}.</p>
        </div>
        <div class="hero-flower" aria-hidden="true">✿</div>
    </section>

    <form class="form-card" action="{{ route('aprendices.update', $aprendiz) }}" method="POST">
        @method('PUT')
        @include('aprendices._form', [
            'aprendiz' => $aprendiz,
            'buttonText' => 'Actualizar aprendiz',
        ])
    </form>
@endsection
