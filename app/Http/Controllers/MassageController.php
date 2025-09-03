<?php

namespace App\Http\Controllers;

use App\Models\Massage;
use Illuminate\Http\Request;

class MassageController extends Controller
{
    public function store(Request $request){
        $validated = $request->validate([
            'name' => 'required|string|max:250',
            'phone'=> 'required|string|max:20',
            'email' => 'required|email|max:255',
            'massage'=> 'required|string'
        ]);

        Massage::create($validated);

        return back()->with('success', 'Pesan Anda telah berhasil dikirim!');
    }
}
