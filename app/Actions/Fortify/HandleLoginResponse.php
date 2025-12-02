<?php

namespace App\Actions\Fortify;

use Illuminate\Http\Request;

class HandleLoginResponse
{
    public function __invoke(Request $request)
    {
        $request->session()->flash('success', 'Welcome back! You have successfully logged in.');
    }
}
