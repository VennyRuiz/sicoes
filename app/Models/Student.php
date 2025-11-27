<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Healthnote;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'curp',
        'name',
        'priap',
        'segap',
        'full_name'
    ];

    public function classroom(): BelongsToMany
    {
        return $this->belongsToMany(Classroom::class)->withPivot(['picture_path'])->withTimestamps();
    }


    
    public function notes(): HasMany
    {
        return $this->hasMany(Note::class);
    }


/*     public function badnote(): HasMany
    {
        return $this->hasMany(Badnote::class);
    }
 */


    
    protected function curp(): Attribute
    {
        return Attribute::make(
            set: function($value){
                return mb_strtoupper($value);
            }
        );
    }

    protected function name(): Attribute
    {
        return Attribute::make(
            set: function($value){
                return mb_strtoupper($value);
            }
        );
    }

    protected function priap(): Attribute
    {
        return Attribute::make(
            set: function($value){
                return mb_strtoupper($value);
            }
        );
    }

    protected function segap(): Attribute
    {
        return Attribute::make(
            set: function($value){
                return mb_strtoupper($value);
            }
        );
    }

    protected function full_name(): Attribute
    {
        return Attribute::make(
            set: function($value){
                return mb_strtoupper(trim($this->priap) . " " . trim($this->segap) . " " . trim($this->name));
            }
        );
    }

}
