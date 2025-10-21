<?php

namespace App\Http\Controllers;
use App\Models\Profile;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        return response()->json(Profile::paginate(10));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
         $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:profiles',
            'location' => 'required',
            'skills' => 'required|array',
            'experience_years' => 'required|integer',
            'hourly_rate' => 'required|numeric'
        ]);

        $profile = Profile::create($request->all());
        return response()->json($profile, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        return response()->json(Profile::findOrFail($id));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $profile = Profile::findOrFail($id);
        $profile->update($request->all());
        return response()->json($profile);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        Profile::findOrFail($id)->delete();
        return response()->json(null, 204);
    }

     public function search($query) {
        $profiles = Profile::where('location', 'like', "%$query%")
            ->orWhereJsonContains('skills', $query)
            ->get();
        return response()->json($profiles);
    }
}
