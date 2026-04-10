<?php

namespace App\Http\Controllers;

abstract class Controller
{
    public function rules()
    {
        return [
            'name' => 'required',
            'price' => 'required|numeric|min:1',
            'image' => 'nullable|image|mimes:jpg,png,jpeg'
        ];
    }
}
