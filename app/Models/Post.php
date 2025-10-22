<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    // Table name since your table is not the default name
    protected $table = 'posts';

    // Primary key name
    protected $primaryKey = 'post_id';

    // Timestamps custom names
    const CREATED_AT = 'created';
    const UPDATED_AT = 'updated';

    // Allow mass assignment
    protected $fillable = [
        'title',
        'text',
        'category_id',
        'user_id'
    ];

    // Link post to user
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
