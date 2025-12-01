<?php

namespace App\DTO\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ArticlesFilterRequest extends FormRequest
{
    public function authorize()
    {
        return true; // allow all authenticated users
    }

    public function rules()
    {
        return [
            'search'        => 'nullable|string',
            'from_date'     => 'nullable|date',
            'to_date'       => 'nullable|date',
            'sources'       => 'nullable|array',
            'sources.*'     => 'string',
            'categories'    => 'nullable|array',
            'categories.*'  => 'string',
            'authors'       => 'nullable|array',
            'authors.*'     => 'string',
            'page'          => 'nullable|integer|min:1',
            'per_page'      => 'nullable|integer|min:1|max:100',
        ];
    }
}
