<?php

declare(strict_types=1);

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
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

    // Aula 05.1
    public function address(): HasOne
    {
        return $this->hasOne(Address::class, 'user_id', 'id');
    }

    // Aula 05.3
    public function books(): HasMany
    {
        return $this->hasMany(Book::class, 'user_id', 'id');
    }

    // Aula 05.4
    public function latestBook(): HasOne
    {
        return $this->hasOne(Book::class, 'user_id', 'id')->latestOfMany('title');
    }

    public function oldestBook(): HasOne
    {
        return $this->hasOne(Book::class, 'user_id', 'id')->oldestOfMany('title');
    }

    public function specificBook(): HasOne
    {
        return $this->books()->one()->ofMany('title', 'max');
    }

    // Aula 05.5 - Model
    public function publisher(): HasOneThrough
    {
        return $this->hasOneThrough(
            Publisher::class,
            Book::class,
            'user_id',
            'book_id',
            'id',
            'id');
    }

    // Collection
    public function publishers(): HasManyThrough
    {
        return $this->hasManyThrough(
            Publisher::class,
            Book::class,
            'user_id',
            'book_id',
            'id',
            'id',
        );
    }

    // Outra Forma de Fazer
    public function publisherTest(): HasOneThrough
    {
        return $this->through('books')->has('bookPublisher')->one();
    }

    // Aula 05.7

    /*public function comments(): MorphMany
    {
        return $this->morphMany(Comment::class, 'commentable');
    }*/

    public function comment(): MorphOne
    {
        return $this->morphOne(Comment::class, 'commentable');
    }
}
