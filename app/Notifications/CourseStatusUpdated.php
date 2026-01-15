<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Course;

class CourseStatusUpdated extends Notification
{

    use Queueable;

    protected $message;
    protected $status;
    protected $courseId;

    public function __construct($message, $status, $courseId)
    {
        $this->message = $message;
        $this->status = $status;
        $this->courseId = $courseId;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toDatabase($notifiable)
    {
        return [
            'message' => $this->message,
            'status' => $this->status,
            'course_id' => $this->courseId,
        ];
    }

 
    /*

    @foreach (auth()->user()->notifications as $notification)
    <div class="notification">
        <p>{{ $notification->data['message'] }}</p>
        <p>Status: {{ $notification->data['status'] }}</p>
        <a href="{{ url('/courses/' . $notification->data['course_id']) }}">Voir le cours</a>
    </div>
@endforeach*/


    /*protected $course;

    // Constructeur pour passer le cours
    public function __construct(Course $course)
    {
        $this->course = $course;
    }

    // Définir les canaux de notification
    public function via($notifiable)
    {
        return ['database'];  // Envoi uniquement via la base de données
    }

    // Notification via la base de données
    public function toDatabase($notifiable)
    {
        return [
            'course_id' => $this->course->id,
            'status' => $this->course->status,
            'message' => 'Le statut de votre cours a été mis à jour.',
        ];
    }*/
}
