<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['code', 'name', 'section_id', 'brand', 'condition'])]
class Instrument extends Model
{
    // The choices shown in the form.
    public const CONDITIONS = ['Good', 'Fair', 'Needs repair'];

    // Each instrument belongs to one section, through its section_id.
    public function section()
    {
        return $this->belongsTo(Section::class);
    }
}
