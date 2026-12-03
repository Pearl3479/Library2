<?php

namespace App\Models;

use App\Models\Book;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Borrow extends Model
{
    //un emprunt a une date d'emprunt et une date de retour
    protected $fillable = [
        'borrow_date', 
        'return_date',
        'book_id',
        'user_id',
    ];
    
    //liaison entre un emprunt et un livre
    public function book():BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    //liaison entre un emprunt et un utilisateur
    public function user():BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
