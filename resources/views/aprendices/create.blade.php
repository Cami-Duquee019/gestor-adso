@extends('layouts.app')

@section('title', 'Nuevo aprendiz | Gestor ADSO')

@section('content')
    <section class="hero">
        <div class="hero-copy">
            <div class="eyebrow"><span class="eyebrow-dot"></span> Un nuevo comienzo</div>
            <h1>Sumemos una<br><em>gran historia.</em></h1>
            <p class="hero-description">Registra los datos para acompañar su proceso.</p>
        </div>
        <div class="hero-flower" aria-hidden="true">✿</div>
    </section>

    <form class="form-card" action="{{ route('aprendices.store') }}" method="POST">
        @include('aprendices._form', [
            'aprendiz' => $aprendiz,
            'buttonText' => 'Guardar aprendiz',
        ])
    </form>
@endsection
