<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Test;

class TestController extends Controller
{
    public function index() {
        return Test::all();
    }

    public function store(Request $request) {
        $test = Test::create([
            'name' => $request->name
        ]);
        return response()->json($test);
    }
}