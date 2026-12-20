<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['code', 'name', 'section', 'brand', 'condition'])]
class Instrument extends Model
{
    // The choices shown in the form. Sections get their own table in the next milestone.
    public const SECTIONS = ['Woodwind', 'Brass', 'Strings', 'Percussion'];

    public const CONDITIONS = ['Good', 'Fair', 'Needs repair'];
}
