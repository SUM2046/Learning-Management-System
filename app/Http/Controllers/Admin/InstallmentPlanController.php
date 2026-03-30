<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InstallmentPlan;
use Illuminate\Http\Request;

class InstallmentPlanController extends Controller
{
    /**
     * Display a listing of installment plans
     */
    public function index(Request $request)
    {
        $query = InstallmentPlan::query();

        // Search functionality
        if ($request->filled('search')) {
            $query->where('name', 'like', "%{$request->search}%")
                  ->orWhere('description', 'like', "%{$request->search}%");
        }

        // Filter by status
        if ($request->filled('status_filter')) {
            $query->where('is_active', $request->status_filter === 'active');
        }

        // Sort
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        // Pagination
        $perPage = $request->get('per_page', 10);
        $plans = $query->paginate($perPage)->withQueryString();

        return view('admin.installment-plans.index', compact('plans'));
    }

    /**
     * Show the form for creating a new installment plan
     */
    public function create()
    {
        return view('admin.installment-plans.create');
    }

    /**
     * Store a newly created installment plan
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'total_installments' => 'required|integer|min:1|max:60',
            'interest_rate' => 'required|numeric|min:0|max:100',
            'processing_fee' => 'nullable|numeric|min:0',
            'interval_days' => 'required|integer|min:1|max:365',
            'late_fee_percentage' => 'nullable|numeric|min:0|max:100',
            'late_fee_fixed' => 'nullable|numeric|min:0',
            'grace_period_days' => 'nullable|integer|min:0|max:30',
            'is_active' => 'boolean',
            'is_default' => 'boolean'
        ]);

        // Handle checkbox fields
        $data = $request->all();
        $data['is_active'] = $request->has('is_active');
        $data['is_default'] = $request->has('is_default');

        // If this is set as default, unset other defaults
        if ($data['is_default']) {
            InstallmentPlan::where('is_default', true)->update(['is_default' => false]);
        }

        InstallmentPlan::create($data);

        return redirect()->route('admin.installment-plans.index')
                        ->with('success', 'Installment plan created successfully.');
    }

    /**
     * Display the specified installment plan
     */
    public function show(InstallmentPlan $installmentPlan)
    {
        $installmentPlan->load('installments.studentEnrollment.student.user');
        return view('admin.installment-plans.show', compact('installmentPlan'));
    }

    /**
     * Show the form for editing the specified installment plan
     */
    public function edit(InstallmentPlan $installmentPlan)
    {
        return view('admin.installment-plans.edit', compact('installmentPlan'));
    }

    /**
     * Update the specified installment plan
     */
    public function update(Request $request, InstallmentPlan $installmentPlan)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'total_installments' => 'required|integer|min:1|max:60',
            'interest_rate' => 'required|numeric|min:0|max:100',
            'processing_fee' => 'nullable|numeric|min:0',
            'interval_days' => 'required|integer|min:1|max:365',
            'late_fee_percentage' => 'nullable|numeric|min:0|max:100',
            'late_fee_fixed' => 'nullable|numeric|min:0',
            'grace_period_days' => 'nullable|integer|min:0|max:30',
            'is_active' => 'boolean',
            'is_default' => 'boolean'
        ]);

        // Handle checkbox fields
        $data = $request->all();
        $data['is_active'] = $request->has('is_active');
        $data['is_default'] = $request->has('is_default');

        // If this is set as default, unset other defaults
        if ($data['is_default']) {
            InstallmentPlan::where('is_default', true)
                          ->where('id', '!=', $installmentPlan->id)
                          ->update(['is_default' => false]);
        }

        $installmentPlan->update($data);

        return redirect()->route('admin.installment-plans.index')
                        ->with('success', 'Installment plan updated successfully.');
    }

    /**
     * Remove the specified installment plan
     */
    public function destroy(InstallmentPlan $installmentPlan)
    {
        try {
            // Check if plan has active installments
            if ($installmentPlan->installments()->exists()) {
                return redirect()->route('admin.installment-plans.index')
                                ->with('error', 'Cannot delete installment plan with active installments.');
            }

            // Check if plan is being used by any enrollments
            if ($installmentPlan->studentEnrollments()->exists()) {
                return redirect()->route('admin.installment-plans.index')
                                ->with('error', 'Cannot delete installment plan that is being used by student enrollments.');
            }

            // If this was the default plan, we need to handle it
            if ($installmentPlan->is_default) {
                // Set another active plan as default if available
                $alternativePlan = InstallmentPlan::where('is_active', true)
                                                ->where('id', '!=', $installmentPlan->id)
                                                ->first();
                
                if ($alternativePlan) {
                    $alternativePlan->update(['is_default' => true]);
                }
            }

            $planName = $installmentPlan->name;
            $installmentPlan->delete();

            return redirect()->route('admin.installment-plans.index')
                            ->with('success', "Installment plan '{$planName}' deleted successfully.");
        } catch (\Exception $e) {
            return redirect()->route('admin.installment-plans.index')
                            ->with('error', 'Failed to delete installment plan: ' . $e->getMessage());
        }
    }
}
