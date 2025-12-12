<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreContractRequest;
use App\Http\Requests\UpdateContractRequest;
use App\Models\Contract;
use App\Models\Product;
use App\Models\User;
use App\Traits\HasTranslatableColumns;
use Illuminate\Http\Request;

class ContractController extends Controller
{
    use HasTranslatableColumns;

    /**
     * Display a listing of the resource.
     */
    public function index($locale)
    {
        $contracts = Contract::with('user', 'product')->latest()->paginate(15);

        return view('admin.contracts.index', compact('contracts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    // ✅ CORRECTED: Added $locale as the first argument
    public function create($locale, Request $request, ?User $user = null)
    {
        if ($user) {
            $users = collect([$user]);
            $selectedUserId = $user->id;
        } else {
            $users = User::where('utype', 'USR')->orderBy('name')->get();
            $selectedUserId = null;
        }

        $nameColumn = $this->getTranslatableColumn('products', $locale);
        $products = Product::orderBy($nameColumn)->get();

        return view('admin.contracts.create', compact('users', 'products', 'selectedUserId'));
    }

    /**
     * Store a newly created resource in storage.
     */
    // ✅ CORRECTED: Added $locale as the second argument after Request
    // ✅ BEST PRACTICE: Using FormRequest instead of Request
    public function store(StoreContractRequest $request, $locale, ?User $user = null)
    {
        $userIdFromRoute = $user ? $user->id : null;

        $contractData = $request->validated();
        if ($userIdFromRoute) {
            $contractData['user_id'] = $userIdFromRoute;
        }

        Contract::create($contractData);

        return redirect()->route('admin.contracts.index', ['locale' => $locale])->with('success', 'Contract created successfully.');
    }

    /**
     * Display the specified resource.
     */
    // ✅ CORRECTED: Added $locale as the first argument
    public function show($locale, Contract $contract)
    {
        $contract->load('user', 'product', 'maintenanceAppointments');

        return view('admin.contracts.show', compact('contract'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    // ✅ CORRECTED: Added $locale as the first argument
    public function edit($locale, Contract $contract)
    {
        $users = User::where('utype', 'USR')->orderBy('name')->get();
        $nameColumn = $this->getTranslatableColumn('products', $locale);
        $products = Product::orderBy($nameColumn)->get();

        return view('admin.contracts.edit', compact('contract', 'users', 'products'));
    }

    /**
     * Update the specified resource in storage.
     */
    // ✅ CORRECTED: Added $locale as the second argument after Request
    // ✅ BEST PRACTICE: Using FormRequest instead of Request
    public function update(UpdateContractRequest $request, $locale, Contract $contract)
    {
        $contract->update($request->validated());

        return redirect()->route('admin.contracts.index', ['locale' => $locale])->with('success', 'Contract updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    // ✅ CORRECTED: Added $locale as the first argument
    public function destroy($locale, Contract $contract)
    {
        $contract->delete();

        return redirect()->route('admin.contracts.index', ['locale' => $locale])->with('success', 'Contract deleted successfully.');
    }
}
