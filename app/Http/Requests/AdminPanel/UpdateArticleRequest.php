<?php

namespace App\Http\Requests\AdminPanel;

use App\Models\Article;
use Illuminate\Foundation\Http\FormRequest;

class UpdateArticleRequest extends FormRequest
{

    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $rules = Article::rules();
        return $rules;
    }
}
