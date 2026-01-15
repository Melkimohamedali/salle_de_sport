@extends('user.app')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4 text-center">📚 Cours disponibles</h2>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif
    @if (session('info'))
        <div class="alert alert-info">{{ session('info') }}</div>
    @endif

    @if ($courses->isEmpty())
        <p class="text-center">Aucun cours disponible pour le moment.</p>
    @else
       <div class="row">
            @foreach ($courses as $course)
                <div class="col-md-4 mb-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title text-primary">{{ $course->title }}</h5>
                            <p class="card-text mb-1"><strong>Coach :</strong> {{ $course->coach->name }}</p>
                            <p class="card-text"><strong>Début :</strong> {{ \Carbon\Carbon::parse($course->start_time)->format('d/m/Y H:i') }}</p>
                        </div>
                        
                            <a href="{{ route('courses.show', $course->id) }}" class="btn btn-outline-primary btn-sm">Détail</a>
                            <form action="{{ route('courses.join', $course->id) }}" method="POST" class="m-0">
                                @csrf
                                <button type="submit" class="btn btn-success btn-sm">S'inscrire</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
