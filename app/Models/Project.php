<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'category',
        'description',
        'image',
        'technologies',
        'project_url',
        'github_url',
        'completion_date',
        'is_featured'
    ];

    protected $casts = [
        'completion_date' => 'date',
        'is_featured' => 'boolean'
    ];

    // Helper method to get image URL
    public function getImageUrlAttribute()
    {
        if ($this->image && \Storage::disk('public')->exists($this->image)) {
            return asset('storage/' . $this->image);
        }
        return asset('images/placeholder-project.jpg');
    }
}