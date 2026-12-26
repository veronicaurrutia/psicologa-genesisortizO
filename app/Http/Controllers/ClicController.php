<?php

namespace App\Http\Controllers;

use App\Models\Clic;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Validation\Rule;

class ClicController extends Controller
{
    public function store(Request $request): Response
    {
        Clic::create($request->validate(['canal' => ['required', Rule::in(array_keys(Clic::CANALES))]]));

        return response()->noContent();
    }
}
