<?php

namespace Modules\Services\App\Http\Admin\Requests;

use Illuminate\Foundation\Http\FormRequest;

final class UpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'              => 'required|string|max:250',
            'alias'             => 'required|string|max:250|unique:services,alias,' . $this->service->id,
            'price'             => 'nullable|integer',
            'parent_id'         => 'nullable|integer',
            'content'           => 'nullable|string',
            'description'       => 'nullable|string',
            'is_active'         => 'nullable|boolean',
            'is_featured'       => 'nullable|boolean',
            'sort_order'        => 'nullable|integer',
            'title_q'           => 'nullable|string',
            'title_w'           => 'nullable|string',
            'description_q'     => 'nullable|string',
            'description_w'     => 'nullable|string',
            'description_e'     => 'nullable|string',
            'description_r'     => 'nullable|string',
            'dop_description'     => 'nullable|string',
        ];
    }
}
