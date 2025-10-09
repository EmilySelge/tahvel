<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Http;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Image\Enums\Fit;
use Spatie\MediaLibrary\MediaCollections\Models\Media;



class User extends Authenticatable implements HasMedia
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;
    use InteractsWithMedia;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'tahvel_cookie'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }


    public function tahvelUser(): mixed {
        $response = Http::withHeaders([
            'cookie' => $this->tahvel_cookie
        ])->get('https://tahvel.edu.ee/hois_back/user');

        if(!$response->ok() || empty($response->body())) {
            return null;
        
        }

        return $response->json();
    }


    
    public function tahvelJournals(): mixed
    {
        $response = Http::withHeaders([
            'cookie' => $this->tahvel_cookie,
        ])->get('https://tahvel.edu.ee/hois_back/journals/studentJournals', [
            'studentId' => 132715,
            'studyYearId' => 708,
        ]);

        if (! $response->ok() || empty($response->body())) {
            return null;
        }

        return $response->json();

    }

    public function registerMediaConversions(?Media $media = null): void
{
    $this
        ->addMediaConversion('preview')
        ->fit(Fit::Contain, 300, 300)
        ->nonQueued();
}




    public function tahvelTasks(): mixed
    {
        $response = Http::withHeaders([
            'cookie' => $this->tahvel_cookie,
        ])->get('https://tahvel.edu.ee/hois_back/journals/studentJournalTasks', [
            'studentId' => 132715,
        ]);

        if (! $response->ok() || empty($response->body())) {
            return null;
        }

        return $response->json();

    }

    public function tahvelStudies(): mixed
    {
        $response = Http::withHeaders([
            'cookie' => $this->tahvel_cookie,
        ])->get('https://tahvel.edu.ee/hois_back/journals/studentJournalStudy', [
            'studentId' => 132715,
        ]);

        if (! $response->ok() || empty($response->body())) {
            return null;
        }

        return $response->json();

    }

    public function tahvelCalendar(): mixed
    {
        $response = Http::withHeaders([
            'cookie' => $this->tahvel_cookie,
        ])->get('https://tahvel.edu.ee/hois_back/academicCalendar/38');

        if (! $response->ok() || empty($response->body())) {
            return null;
        }

        return $response->json();

    }
 
}
