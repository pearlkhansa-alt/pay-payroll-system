<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class SalaryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'employee_id'             => 'required|exists:employees,id',
            'gaji_pokok'              => 'required|numeric|min:1',
            'tunjangan_makan'         => 'nullable|min:0',
            'tunjangan_transportasi'  => 'nullable|min:0',
            'potongan'                => 'nullable|min:0',
            'gaji_bersih'             => 'nullable|min:0',
            'bulan'                   => 'required|numeric|min:1|max:12',
            'tahun'                   => 'required|integer|min:2020|max:2030',

        ];
    }
}
