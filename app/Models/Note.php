<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;



class Note extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'body',
        'minuspoints',
        'student_id',
        'notetype_id',
        'user_id'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function notetype(): BelongsTo
    {
        return $this->belongsTo(Notetype::class);
    }

    protected function title(): Attribute
    {
        return Attribute::make(
            set: function($value){
                return mb_strtoupper($value);
            }
        );
    }

    protected function body(): Attribute
    {
        return Attribute::make(
            set: function($value){
                return mb_strtoupper($value);
            }
        );
    }

}
