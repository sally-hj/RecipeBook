<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CookingAdvice extends Model
{
    use HasFactory;

    // Optionally specify the table name if it's different from the default (plural of the model name)
    protected $table = 'cooking_advices';

    // Specify the fillable fields
    protected $fillable = ['title', 'content', 'user_id'];
}
