<?php

namespace App\Domains\Article\Models;

use App\Domains\ArticleEquipement\Models\ArticleEquipement;
use App\Models\Basemodel;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Article extends Basemodel
{
    use HasFactory;
    
    protected $guarded = [];

    public function articleequipements()
    {
        return $this->hasMany(ArticleEquipement::class, 'article_id');
    }
}