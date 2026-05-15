<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class BookRequest extends FormRequest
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
            'category_id'   => 'required',
            'title'         => 'required',
            'author'        => 'required',
            'publisher'     => 'required',
            'year'          => 'required|integer',
            'stock'         => 'required|integer',
            'cover'         => 'image|mimes:jpg,jpeg,png|max:2048',
            'description'   => 'required',
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required' => 'Kategori wajib dipilih',
            'title.required'       => 'Judul buku wajib diisi',
            'author.required'      => 'Penulis wajib diisi',
            'publisher.required'   => 'Penerbit wajib diisi',
            'year.integer'         => 'Tahun harus berupa angka',
            'stock.integer'        => 'Stock harus berupa angka',
            'cover.image'          => 'Cover wajib berupa gambar',
            'description.required' => 'Deskripsi wajib diisi',
        ];
    }
}


