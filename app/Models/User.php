<?php
namespace App\Models;
use Database\Factories\UserFactory;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;

use Illuminate\Database\Eloquent\Relations\HasMany;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

use App\Models\Course;


// Added 'role' for user distinction
#[Fillable(['name', 'email', 'password', 'role'])]

// Hide sensitive fields 
#[Hidden(['password', 'remember_token'])]

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',

            // Automatically hash passwords
            'password' => 'hashed',
        ];
    }

    // A user can have multiple courses
    public function courses(): HasMany
    {
        return $this->hasMany(Course::class);
    }
}
