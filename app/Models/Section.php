<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name'])]
class Section extends Model
{
    // One section has many instruments.
    public function instruments()
    {
        return $this->hasMany(Instrument::class);
    }
}
