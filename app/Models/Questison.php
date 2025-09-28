<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Questison extends Model
{
    use HasFactory;
    protected $fillable=[
        'questions_ar',
        'questions_en',
        'answers_ar',
        'answers_en',
    ];
    public  function getQuestionsAttribute()
    {
        return $this['questions_'.app()->getLocale()];
    }
    public  function getAnswersAttribute()
    {
        return $this['answers_'.app()->getLocale()];
    }

}
