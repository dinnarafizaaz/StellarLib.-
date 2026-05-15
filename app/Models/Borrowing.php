<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Override;

class Borrowing extends Model
{
    protected $primaryKey = 'id';
    public $incrementing = true;
    protected $keyType = 'int';
    protected $table = 'borrowings';
    protected $fillable = [
        'code',
        'name',
        'phone',
        'book_id',
        'borrow_date',
        'return_date',
        'duration',
        'status',
    ];
    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class, 'book_id');
    }
}
