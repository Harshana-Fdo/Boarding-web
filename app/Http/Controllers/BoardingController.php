<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BoardingRoom;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage; // පින්තූර මැකීමට මෙය අවශ්‍යයි

class BoardingController extends Controller
{
    // 1. දැන්වීමක් ඇතුළත් කරන Form එක පෙන්වීම
    public function create()
    {
        return view('boardings.create');
    }

    // 2. දැන්වීමේ දත්ත Save කිරීම
    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'price'       => 'required|numeric',
            'location'    => 'required|string',
            'gender'      => 'required',
            'contact'     => 'required',
            'description' => 'required',
            'images.*'    => 'image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $imagePaths = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                // public storage එකට upload කිරීම
                $imagePaths[] = $image->store('boardings', 'public');
            }
        }

        BoardingRoom::create([
            'user_id'     => Auth::id(),
            'title'       => $request->title,
            'price'       => $request->price,
            'location'    => $request->location,
            'gender'      => $request->gender,
            'contact'     => $request->contact,
            'description' => $request->description,
            'images'      => json_encode($imagePaths),
        ]);

        return redirect()->route('dashboard')->with('success', 'දැන්වීම සාර්ථකව ඇතුළත් කරන ලදී!');
    }

    // 3. තනි දැන්වීමක් පෙන්වීම (Show Page)
    public function show($id)
    {
        $ad = BoardingRoom::findOrFail($id);
        return view('boardings.show', compact('ad'));
    }

    // 4. දැන්වීමක් සම්පූර්ණයෙන්ම මකා දැමීම (Delete)
    public function destroy($id)
    {
        // ඩේටාබේස් එකෙන් ඇඩ් එක සොයාගැනීම
        $ad = BoardingRoom::findOrFail($id);

        // අදාළ පින්තූර storage එකෙන් මකා දැමීම
        $images = json_decode($ad->images);
        if ($images) {
            foreach ($images as $image) {
                Storage::disk('public')->delete($image);
            }
        }

        // ඩේටාබේස් එකෙන් record එක මැකීම
        $ad->delete();

        return redirect()->route('dashboard')->with('success', 'දැන්වීම සාර්ථකව මකා දමන ලදී!');
    }

    // 1. Edit පේජ් එක පෙන්වීම
public function edit($id)
{
    $ad = BoardingRoom::findOrFail($id);

    // තමන්ගේම ඇඩ් එකක්ද කියා පරීක්ෂා කිරීම (ආරක්ෂාව සඳහා)
    if ($ad->user_id !== Auth::id()) {
        return redirect()->route('dashboard')->with('error', 'ඔබට මෙම දැන්වීම සංස්කරණය කළ නොහැක.');
    }

    return view('boardings.edit', compact('ad'));
}

// 2. වෙනස් කළ දත්ත Save කිරීම
public function update(Request $request, $id)
{
    $ad = BoardingRoom::findOrFail($id);

    $request->validate([
        'title'       => 'required|string|max:255',
        'price'       => 'required|numeric',
        'location'    => 'required|string',
        'gender'      => 'required',
        'contact'     => 'required',
        'description' => 'required',
        'images.*'    => 'image|mimes:jpeg,png,jpg|max:2048',
    ]);

    $imagePaths = json_decode($ad->images) ?? [];

    // අලුත් පින්තූර තිබේ නම් පමණක් එකතු කිරීම
    if ($request->hasFile('images')) {
        foreach ($request->file('images') as $image) {
            $imagePaths[] = $image->store('boardings', 'public');
        }
    }

    $ad->update([
        'title'       => $request->title,
        'price'       => $request->price,
        'location'    => $request->location,
        'gender'      => $request->gender,
        'contact'     => $request->contact,
        'description' => $request->description,
        'images'      => json_encode($imagePaths),
    ]);

    return redirect()->route('dashboard')->with('success', 'දැන්වීම සාර්ථකව යාවත්කාලීන කරන ලදී!');
}
}
