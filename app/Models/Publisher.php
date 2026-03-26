<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;

class Publisher extends Model
{
    // Aula 05.5
    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class, 'book_id', 'id');
    }

    // Não funciona, pois book não tem uma chave de relação com publisher
    // NÃO ESTÁ SENDO USADA.
    /*public function user(): HasOneThrough
    {
        return $this->hasOneThrough(
            User::class,
            Book::class,
            'user_id',
            'id', // O que relaciona publisher com Book aqui? nada!
            'id',
            'id'
        );
    }*/

    public function userTest(): HasOneThrough
    {
        return $this->through('book')->has('user')->one();
    }
}
