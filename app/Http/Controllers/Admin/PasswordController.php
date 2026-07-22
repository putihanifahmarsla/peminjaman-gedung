<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class PasswordController extends Controller
{
    public function update(Request $request)
    {
        $request->validate(
            [
                'current_password' => 'required',

                'password' => [
                    'required',
                    'confirmed',
                    'min:8',
                    'different:current_password'
                ]
            ],
            [
                'current_password.required' =>
                'Password lama wajib diisi.',

                'password.required' =>
                'Password baru wajib diisi.',

                'password.confirmed' =>
                'Konfirmasi password tidak sesuai.',

                'password.min' =>
                'Password minimal 8 karakter.',

                'password.different' =>
                'Password baru harus berbeda dengan password lama.',
            ]
        );

        /** @var User $user */
        $user = Auth::user();

        if (! Hash::check($request->current_password, $user->password)) {
            return response()->json([
                'errors' => [
                    'current_password' => ['Password lama salah.']
                ]
            ], 422);
        }

        $user->password = Hash::make($request->password);
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Password berhasil diperbarui.'
        ]);
    }
}
