<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
        $this->middleware(['role.permission:view-settings'])->only(['index', 'show']);
        $this->middleware(['role.permission:edit-settings'])->only(['edit', 'update']);
    }

    /**
     * Show the system settings page
     */
    public function index()
    {
        // Load the first (or only) settings record
        $setting = Setting::first();

        // If none exists, create a default one
        if (!$setting) {
            $setting = Setting::create([]);
        }

        return view('settings.index', compact('setting'));
    }

    /**
     * Show the edit form
     */
    public function edit($id)
    {
        $setting = Setting::findOrFail($id);
        return view('settings.edit', compact('setting'));
    }

    /**
     * Update settings
     */
    public function update(Request $request, $id)
    {
        $setting = Setting::findOrFail($id);

        // Validate inputs (optional: customize as needed)
        $data = $request->validate([
            'company_name' => 'required|string|max:255',
            'company_address' => 'nullable|string|max:255',
            'company_city' => 'nullable|string|max:100',
            'company_country' => 'nullable|string|max:100',
            'company_phone' => 'nullable|string|max:50',
            'company_email' => 'nullable|email|max:100',
            'company_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',

            'invoice_prefix' => 'required|string|max:10',
            'invoice_start_number' => 'required|integer',
            'invoice_date_format' => 'required|string|max:20',
            'invoice_footer' => 'nullable|string',
            'invoice_include_logo' => 'sometimes|boolean',

            'receipt_prefix' => 'required|string|max:10',
            'receipt_start_number' => 'required|integer',
            'receipt_date_format' => 'required|string|max:20',
            'receipt_footer' => 'nullable|string',
            'receipt_include_logo' => 'sometimes|boolean',
            'receipt_width_mm' => 'required|integer',

            'show_supplier_email' => 'sometimes|boolean',
            'show_supplier_phone' => 'sometimes|boolean',
            'show_warehouse_info' => 'sometimes|boolean',
            'show_qr_code' => 'sometimes|boolean',
            'show_notes' => 'sometimes|boolean',
            'qr_code_size' => 'required|integer',

            'currency_symbol' => 'required|string|max:5',
            'tax_label' => 'required|string|max:50',
            'discount_label' => 'required|string|max:50',
        ]);

        // Handle logo upload
        if ($request->hasFile('company_logo')) {
            $logoPath = $request->file('company_logo')->store('uploads/settings', 'public');
            $data['company_logo'] = $logoPath;
        }

        // Convert checkboxes to boolean
        $checkboxes = [
            'invoice_include_logo',
            'receipt_include_logo',
            'show_supplier_email',
            'show_supplier_phone',
            'show_warehouse_info',
            'show_qr_code',
            'show_notes'
        ];

        foreach ($checkboxes as $field) {
            $data[$field] = $request->has($field);
        }

        $setting->update($data);

        return redirect()->route('settings.index')->with('success', 'Settings updated successfully.');
    }
}
