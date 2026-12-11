<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\UserRequest;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    /**
     * Display the specified information of the token bearer.
     */

    public function show(Request $request)
    {
        $user = User::findOrFail($request->user()->id);
        return response()->json($user);
    }
    
    /**
     * Update image of the specific id from resource.
     */

    public function image(UserRequest $request)
    {
    
        $user = User::findOrFail($request->user()->id); 

        if (! is_null($user->image)) {
            Storage::disk('public')->delete($user->image);
        }

        $user->image = $request->file('image')->store('images', 'public');

        $user->save();

        return $user;
    }
}
