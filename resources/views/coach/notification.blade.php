@extends('coach.app')
@section('content')

<h2>notification</h2>

 


@if (auth()->user()->notifications->isEmpty())
<p>Aucune notification pour le moment.</p>
@else
@foreach (auth()->user()->notifications as $notification)
    <div class="card mb-3 p-3">
        <p><strong>Message :</strong> {{ $notification->data['message'] }}</p>
        <p><strong>Status :</strong> {{ $notification->data['status'] }}</p>
        @if (isset($notification->data['course_id']) && !empty($notification->data['course_id']))
        <a href="{{ route('coach.courses.show', ['id' => $notification->data['course_id']]) }}" class="btn btn-primary btn-sm">
            Voir le cours
        </a>
    @endif
    

       
    </div>
@endforeach
@endif



@endsection
