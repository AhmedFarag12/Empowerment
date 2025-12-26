<?php

namespace App\Http\Requests\AdminPanel;
use App\Models\CategoryArticle;
use Illuminate\Foundation\Http\FormRequest;

class CreateCategoryArticleRequest extends FormRequest
{

    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return CategoryArticle::rules();
    }
}
