<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Post extends Model {
    use HasFactory;
    protected $fillable = [
        'category_id','writer_id','title','slug','excerpt','body','published_at','is_popular'
    ];
    protected $casts = ['published_at'=>'datetime','is_popular'=>'boolean'];
    public function category(){ return $this->belongsTo(Category::class); }
    public function writer(){ return $this->belongsTo(Writer::class); }
    public function scopeLatestPublished($q){ return $q->whereNotNull('published_at')->orderByDesc('published_at'); }
    public function scopePopular($q){ return $q->where('is_popular',true); }
}
