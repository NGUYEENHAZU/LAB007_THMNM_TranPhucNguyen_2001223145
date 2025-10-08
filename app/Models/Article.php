<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    public static function findOrFail($id)
    {
        // Dữ liệu tạm
        $articles = [
            1 => ['id' => 1, 'title' => 'Giới thiệu Laravel'],
            2 => ['id' => 2, 'title' => 'Blade Components'],
        ];
        return (object)($articles[$id] ?? abort(404));
    }
}
