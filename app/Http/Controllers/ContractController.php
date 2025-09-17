<?php

namespace App\Http\Controllers;

use App\Models\Contract;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;


class ContractController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       $contracts = Contract::all();
        return view('backend.message.message', compact('contracts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:contracts,email|max:255',
            'contract_number' => 'required|max:100',
            'description' => 'required|string',
        ]);

        if ($validator->fails()) {
            flash()->option('position', 'bottom-center')
                ->option('timeout', 5000)
                ->error('Contract submission failed!');
            
            return redirect()->back()->withErrors($validator)->withInput();
        }

        Contract::create($validator->validated());

        flash()->option('position', 'bottom-center')
            ->option('timeout', 5000)
            ->success('Contract submitted successfully!');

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
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $contract = Contract::findOrFail($id);
        $contract->delete();

        sweetalert()->success('Your Post delete successfully.');

        return redirect()->back();
    }
}
