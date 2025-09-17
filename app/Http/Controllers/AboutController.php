<?php

namespace App\Http\Controllers;

use App\Models\Home;
use App\Models\About;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AboutController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {   
        
        
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $profiles = About::all();
        return view('backend.about.about', compact('profiles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'title' => 'nullable|string',
            'sub_title' => 'nullable|string',
            'description' => 'nullable|string',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'picture_2' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'cv' => 'nullable|mimes:pdf|max:2048',
        ]);

        // Upload files if available
        if ($request->hasFile('profile_image')) {
            $validated['profile_image'] = $request->file('profile_image')
                ->store('profile_images', 'public');
        }

        if ($request->hasFile('picture_2')) {
            $validated['picture_2'] = $request->file('picture_2')
                ->store('picture_2', 'public');
        }

        if ($request->hasFile('cv')) {
            $validated['cv'] = $request->file('cv')
                ->store('cv', 'public');
        }


        if (About::count() >= 1) {
            flash()
                ->option('position', 'bottom-center')
                ->option('timeout', 5000)
                ->option('ltr', true)
                ->error('Duplicate Entry Not Allow!');
            return redirect()->back()->with('error');
        }
        

        flash()
            ->option('position', 'bottom-center')
            ->option('timeout', 5000)
            ->option('ltr', true)
            ->success('Post Created Successfully!');

        if(About::create($validated)){
            
            return redirect()->back()->with('success');

        }else{
            
        flash()
            ->option('position', 'bottom-center')
            ->option('timeout', 5000)
            ->option('ltr', true)
            ->error('Something Went Wrong!');
            
            return redirect()->back()->with('error');
        }
    }



    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $about = About::find($id);
        return view('backend.about.aboutEdit', compact('about'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, About $about)
    {
        $validated = $request->validate([
            'name' => 'nullable|string|max:255',
            'title' => 'nullable|string|max:255',
            'sub_title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'profile_image' => 'nullable|image|max:2048',
            'picture_2' => 'nullable|image|max:2048',
            'cv' => 'nullable|mimes:pdf|max:2048',
        ]);

        // $data = $request->only(['name', 'title', 'sub_title', 'description']);

        if ($request->hasFile('profile_image')) {
            if ($about->profile_image) {
                Storage::disk('public')->delete($about->profile_image);
            }
            $validated['profile_image'] = $request->file('profile_image')->store('profile_images', 'public');
        }

        if ($request->hasFile('picture_2')) {
            if ($about->picture_2) {
                Storage::disk('public')->delete($about->picture_2);
            }
            $validated['picture_2'] = $request->file('picture_2')->store('picture_2', 'public');
        }

        if ($request->hasFile('cv')) {
            if ($about->cv) {
                Storage::disk('public')->delete($about->cv);
            }
            $validated['cv'] = $request->file('cv')->store('cv', 'public');
        }

        $about->update($validated);

        flash()
            ->option('position', 'bottom-center')
            ->option('timeout', 5000)
            ->option('ltr', true)
            ->success('Your changes have been saved!');

        return redirect()->route('about')->with('success');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(About $about)
    {
        if ($about->profile_image) {
            Storage::disk('public')->delete($about->profile_image);
        }
        if ($about->picture_2) {
            Storage::disk('public')->delete($about->picture_2);
        }
        if ($about->cv) {
            Storage::disk('public')->delete($about->cv);
        }

        $about->delete();

         sweetalert()->success('Your Post delete successfully.');

        return redirect()->route('about')->with('success');
    }
}
