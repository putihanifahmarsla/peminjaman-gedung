<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlockedEmail;
use Illuminate\Http\Request;

class BlockedEmailController extends Controller
{
    // Menampilkan daftar email yang diblokir
    public function index()
    {
        $blockedEmails = BlockedEmail::latest()->paginate(10);

        return view(
            'admin.blocked-emails.index',
            compact('blockedEmails')
        );
    }

    // Menambahkan email yang diblokir
    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:blocked_emails,email',
            'reason' => 'nullable|string'
        ]);

        BlockedEmail::create([
            'email' => $request->email,
            'reason' => $request->reason
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Email berhasil diblokir.'
        ]);
    }

    // Menghapus email yang diblokir
    public function destroy(BlockedEmail $blockedEmail)
    {
        $blockedEmail->delete();

        return redirect()
            ->route('admin.blocked-emails.index')
            ->with(
                'success',
                'Blokir email berhasil dibuka.'
            );
    }
}
