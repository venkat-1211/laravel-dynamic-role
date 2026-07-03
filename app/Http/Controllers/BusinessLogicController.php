<?php

namespace App\Http\Controllers;

use App\Models\BusinessLogic;
use App\Repositories\Interfaces\BusinessLogicRepositoryInterface;
use Illuminate\Http\Request;

class BusinessLogicController extends Controller
{
    protected $businessLogicRepository;

    public function __construct(BusinessLogicRepositoryInterface $businessLogicRepository)
    {
        $this->businessLogicRepository = $businessLogicRepository;
    }

    public function index()
    {
        $businessLogics = $this->businessLogicRepository->all();

        return view('business_logic.index', compact('businessLogics'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'unique:business_logics,name|required|string|max:100',
        ]);
        $this->businessLogicRepository->create($request->all());

        return redirect()->route('business-logics.index')->with('success', 'Business Logic created successfully');
    }

    public function edit(BusinessLogic $businessLogic)
    {
        return response()->json($businessLogic);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'name' => "unique:business_logics,name,{$request->id}|required|string|max:100",
        ]);
        $BusinessLogic = $this->businessLogicRepository->find($request->id);
        $BusinessLogic->update($request->all());

        return redirect()->route('business-logics.index')->with('success', 'Business Logic updated successfully');
    }

    public function destroy($id)
    {
        $BusinessLogic = $this->businessLogicRepository->find($id);
        $BusinessLogic->delete();

        return redirect()->route('business-logics.index')->with('success', 'Business Logic deleted successfully');
    }
}
