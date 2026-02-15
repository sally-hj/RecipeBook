<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RecommendedByChef extends Model
{
    use HasFactory;

    protected $table = 'recommended_by_chef'; // Table name
    protected $fillable = ['recipe_id', 'reason']; // Fillable fields

    // Define the relationship to Recipe
    public function recipe()
    {
        return $this->belongsTo(Recipe::class);
    }
}
