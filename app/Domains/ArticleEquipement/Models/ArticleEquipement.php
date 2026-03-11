<?php

namespace App\Domains\ArticleEquipement\Models;

use App\Domains\Article\Models\Article;
use App\Models\Basemodel;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ArticleEquipement extends Basemodel
{
    use HasFactory;
    
    protected $guarded = [];

    public function article()
    {
        return $this->hasMany(Article::class, 'article_id');
    }

    /**
     * Utilisateur actuellement détenteur
     */
    public function utilisateur()
    {
        return $this->belongsTo(User::class, 'utilisateur_id');
    }
}