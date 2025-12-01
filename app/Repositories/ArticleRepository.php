<?php

namespace App\Repositories;

use App\Models\Article;

class ArticleRepository
{
    public function query()
    {
        return Article::query();
    }

    public function findById(int $id)
    {
        return Article::findOrFail($id);
    }

}
