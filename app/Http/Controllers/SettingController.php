<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class SettingController extends Controller
{
    /**
     * Show the configuration settings dashboard view panel.
     */
    public function index()
    {
        // Load settings and format them into an easily accessible collection map
        $settings = Setting::all()->pluck('value', 'key');

        return view('settings.index', compact('settings'));
    }

    /**
     * Bulk update settings records.
     */
    public function update(Request $request)
    {
        $request->validate([
            'company_name' => ['required', 'string', 'max:255'],
            'company_email' => ['required', 'email', 'max:255'],
            'company_phone' => ['nullable', 'string', 'max:20'],
            'currency_code' => ['required', 'string', 'max:10'],
            'currency_symbol' => ['required', 'string', 'max:5'],
            'tax_rate' => ['required', 'numeric', 'min:0', 'max:100'],
            'invoice_prefix' => ['required', 'string', 'max:10'],
            'purchase_prefix' => ['required', 'string', 'max:10'],
            'company_logo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,svg', 'max:2048'],
        ]);

        // 1. Process regular string inputs group by group
        $generalInputs = ['company_name', 'company_email', 'company_phone', 'company_address'];
        foreach ($generalInputs as $key) {
            Setting::set($key, $request->input($key), 'general');
        }

        $financeInputs = ['currency_code', 'currency_symbol', 'tax_rate'];
        foreach ($financeInputs as $key) {
            Setting::set($key, $request->input($key), 'finance');
        }

        $prefixInputs = ['invoice_prefix', 'purchase_prefix', 'staff_prefix'];
        foreach ($prefixInputs as $key) {
            Setting::set($key, strtoupper($request->input($key)), 'prefix');
        }

        // 2. Process Logo Upload if provided
        if ($request->hasFile('company_logo')) {
            $file = $request->file('company_logo');
            $fileName = 'logo_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/system'), $fileName);

            // Delete old file if it exists to maintain cleaner folders
            $oldLogo = Setting::get('company_logo');
            if ($oldLogo && file_exists(public_path('uploads/system/' . $oldLogo))) {
                @unlink(public_path('uploads/system/' . $oldLogo));
            }

            Setting::set('company_logo', $fileName, 'general');
        }

        return redirect()->back()->with('success', 'System parameters updated successfully.');
    }
}
