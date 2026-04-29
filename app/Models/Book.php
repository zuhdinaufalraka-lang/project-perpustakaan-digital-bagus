<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'author', 'description', 'isbn', 'cover_image',
        'file_path', 'status', 'stock', 'publish_date', 'category'
    ];

    protected $casts = ['publish_date' => 'date'];

    public function borrows()
    {
        return $this->hasMany(Borrow::class);
    }
}