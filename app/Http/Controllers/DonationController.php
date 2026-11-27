<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DonationController extends Controller
{
    private function rules()
    {
        return [
            'donor_name' => 'required|string|max:100',
            'amount'     => 'required|integer|min:1000',
            'tujuan'     => 'required|in:' . implode(',', Donation::TUJUAN),
            'message'    => 'nullable|string|max:255',
        ];
    }

    public function index()
    {
        $donations = Donation::latest()->get();
        $total     = $donations->sum('amount');
        $perTujuan = $donations->groupBy('tujuan')->map->sum('amount');

        return view('donations.index', compact('donations', 'total', 'perTujuan'));
    }

    public function create()
    {
        return view('donations.form');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules() + ['bukti' => 'required|image|max:2048']);
        $data['bukti'] = $request->file('bukti')->store('bukti', 'public');

        Donation::create($data);

        return redirect()->route('donations.index')->with('success', 'Donasi berhasil dikirim. Terima kasih.');
    }

    public function edit(Donation $donation)
    {
        return view('donations.form', compact('donation'));
    }

    public function update(Request $request, Donation $donation)
    {
        $data = $request->validate($this->rules() + ['bukti' => 'nullable|image|max:2048']);
        unset($data['bukti']);

        if ($request->hasFile('bukti')) {
            if ($donation->bukti) {
                Storage::disk('public')->delete($donation->bukti);
            }
            $data['bukti'] = $request->file('bukti')->store('bukti', 'public');
        }

        $donation->update($data);

        return redirect()->route('donations.index')->with('success', 'Donasi berhasil diperbarui.');
    }

    public function destroy(Donation $donation)
    {
        if ($donation->bukti) {
            Storage::disk('public')->delete($donation->bukti);
        }

        $donation->delete();

        return redirect()->route('donations.index')->with('success', 'Donasi berhasil dihapus.');
    }
}