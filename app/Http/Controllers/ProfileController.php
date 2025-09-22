<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\User;

class ProfileController extends Controller
{
    public function show()
    {
        $user = Auth::user()->load('lokasi');
        return view('profile.show', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        // Debug logging
        \Log::info('Profile update request', [
            'user_id' => $user->id,
            'has_avatar_file' => $request->hasFile('avatar'),
            'has_signature_file' => $request->hasFile('signature'),
            'delete_avatar' => $request->delete_avatar,
            'delete_signature' => $request->delete_signature,
            'all_input' => $request->all()
        ]);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:30',
            'alamat' => 'nullable|string|max:500',
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'signature' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
            'delete_avatar' => 'nullable|boolean',
            'delete_signature' => 'nullable|boolean',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->alamat = $request->alamat;

        if ($request->hasFile('avatar')) {
            // Convert image to base64 and store in database
            $avatarFile = $request->file('avatar');
            $avatarData = base64_encode(file_get_contents($avatarFile->getRealPath()));
            $user->avatar = $avatarData;

            \Log::info('Avatar uploaded', [
                'user_id' => $user->id,
                'file_size' => $avatarFile->getSize(),
                'file_type' => $avatarFile->getMimeType(),
                'encoded_size' => strlen($avatarData)
            ]);
        }

        if ($request->hasFile('signature')) {
            // Convert image to base64 and store in database
            $signatureFile = $request->file('signature');
            $signatureData = base64_encode(file_get_contents($signatureFile->getRealPath()));
            $user->signature = $signatureData;
        }

        // Handle delete avatar
        if ($request->delete_avatar) {
            $user->avatar = null;
        }

        // Handle delete signature
        if ($request->delete_signature) {
            $user->signature = null;
        }

        $user->save();

        \Log::info('Profile saved', [
            'user_id' => $user->id,
            'avatar_exists' => !is_null($user->avatar),
            'signature_exists' => !is_null($user->signature)
        ]);

        return back()->with('success', 'Profile berhasil diupdate!');
    }

    public function getAvatar($id)
    {
        $user = User::findOrFail($id);

        if (!$user->avatar) {
            abort(404);
        }

        $avatarData = base64_decode($user->avatar);

        // Detect image type from binary data
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_buffer($finfo, $avatarData);
        finfo_close($finfo);

        return response($avatarData)
            ->header('Content-Type', $mimeType ?: 'image/jpeg')
            ->header('Content-Length', strlen($avatarData))
            ->header('Cache-Control', 'public, max-age=3600');
    }

    public function getSignature($id)
    {
        $user = User::findOrFail($id);

        if (!$user->signature) {
            abort(404);
        }

        $signatureData = base64_decode($user->signature);

        // Detect image type from binary data
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mimeType = finfo_buffer($finfo, $signatureData);
        finfo_close($finfo);

        return response($signatureData)
            ->header('Content-Type', $mimeType ?: 'image/jpeg')
            ->header('Content-Length', strlen($signatureData))
            ->header('Cache-Control', 'public, max-age=3600');
    }

    public function updatePassword(Request $request)
    {
        $user = Auth::user();
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:8|confirmed',
        ]);
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Password lama salah!']);
        }
        $user->password = Hash::make($request->password);
        $user->save();
        return back()->with('success', 'Password berhasil diubah!');
    }
}
