<?php

namespace App\Http\Controllers;

use App\Models\Portfolio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class PortfolioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {   
        $portfolios = Portfolio::all();
        return view('backend.portfolio.portfolio', compact('portfolios'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
    
    $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'porfolio_link' => 'required',
            'portfolio_image' => 'required|image|mimes:jpeg,png,jpg|max:2048'
        ]);

             if ($request->hasFile('portfolio_image')){
                 $request->file('portfolio_image')
                ->store('portfolio_images', 'public');
        }

        if ($validator->fails()) {
            
            flash()->option('position', 'bottom-center')
                ->option('timeout', 5000)
                ->error('Portfolio Created failed!');
            
            return redirect()->back()->withErrors($validator)->withInput();
        }

        Portfolio::create($validator->validated());

        flash()->option('position', 'bottom-center')
            ->option('timeout', 5000)
            ->success('Portfolio Created successfully');

        return redirect()->back();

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
        $portfolio = Portfolio::find($id);
        return view('backend.portfolio.portfolioEdit', compact('portfolio'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Portfolio $portfolio)
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'porfolio_link' => 'nullable',
            'portfolio_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('portfolio_image')) {
            if ($portfolio->portfolio_image) {
                Storage::disk('public')->delete($portfolio->portfolio_image);
            }
            $validated['portfolio_image'] = $request->file('portfolio_image')->store('portfolio_images', 'public');
        }
        

        if( $portfolio->update($validated)){
       
        
        flash()
            ->option('position', 'bottom-center')
            ->option('timeout', 5000)
            ->option('ltr', true)
            ->success('Portfolio item updated successfully.');
        
            return redirect('portfolio')->with('success');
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
     * Remove the specified resource from storage.
     */
    public function destroy(Portfolio $portfolio)
    {
        if ($portfolio->portfolio_image) {
            Storage::disk('public')->delete($portfolio->portfolio_image);
        }

        $portfolio->delete();

        flash()
            ->option('position', 'bottom-center')
            ->option('timeout', 5000)
            ->option('ltr', true)
            ->success('Post Deleted Successfully');

        return redirect()->back()->with('success');
    }
}
