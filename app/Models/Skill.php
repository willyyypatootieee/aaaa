<?php

namespace App\Models;

use Database\Factories\SkillFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'level', 'description'])]
class Skill extends Model
{
    public const array LEVELS = ['Pemula', 'Menengah', 'Mahir', 'Pakar'];

    /** @use HasFactory<SkillFactory> */
    use HasFactory;
}
