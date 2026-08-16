<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LeadController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        if (filled($request->input('org_cr'))) {
            return response()->json(['ok' => true]);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'organisation' => ['nullable', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:120'],
            'phone' => ['required', 'string', 'max:24'],
            'topic' => ['nullable', 'string', 'max:40'],
            'message' => ['nullable', 'string', 'max:2000'],
            'lang' => ['nullable', 'in:ar,en'],
            'source' => ['nullable', 'string', 'max:80'],
        ]);

        Lead::query()->create($data);

        return response()->json(['ok' => true], 201);
    }
}
