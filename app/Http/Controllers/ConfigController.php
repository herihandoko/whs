<?php

namespace App\Http\Controllers;

use App\Models\Config;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class ConfigController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'permission:manage_configs']);
    }

    public function index()
    {
        $groups = Config::getGroups();
        $activeGroup = request('group', 'general');
        $configs = Config::getGroup($activeGroup);

        return view('configs.index', compact('groups', 'activeGroup', 'configs'));
    }

    public function update(Request $request)
    {
        foreach ($request->except('_token') as $key => $value) {
            $config = Config::where('key', $key)->first();

            if ($config) {
                if ($config->type === 'file' && $request->hasFile($key)) {
                    // Delete old file if exists
                    if ($config->value) {
                        Storage::disk('public')->delete($config->value);
                    }

                    // Store new file
                    $path = $request->file($key)->store('configs', 'public');
                    $value = $path;
                }

                $config->update(['value' => $value]);
                Cache::forget('config.' . $key);
            }
        }

        return redirect()->back()->with('success', 'Configuration updated successfully.');
    }

    /**
     * Generate API token for sync
     */
    public function generateSyncToken(Request $request)
    {
        try {
            $user = auth()->user();

            // Delete existing sync tokens
            $user->tokens()->where('name', 'like', 'sync-token%')->delete();

            // Generate new token
            $tokenName = 'sync-token-' . now()->format('Y-m-d-H-i-s');
            $token = $user->createToken($tokenName);

            return response()->json([
                'success' => true,
                'token' => $token->plainTextToken,
                'token_name' => $tokenName,
                'message' => 'Sync token generated successfully!'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to generate token: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get current sync token
     */
    public function getSyncToken()
    {
        try {
            $user = auth()->user();
            $syncToken = $user->tokens()->where('name', 'like', 'sync-token%')->first();

            if ($syncToken) {
                return response()->json([
                    'success' => true,
                    'token' => $syncToken->plainTextToken,
                    'token_name' => $syncToken->name,
                    'created_at' => $syncToken->created_at
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'No sync token found'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get token: ' . $e->getMessage()
            ], 500);
        }
    }

    public function seed()
    {
        $configs = [
            // General
            [
                'key' => 'app_name',
                'value' => 'WMS',
                'type' => 'text',
                'group' => 'general',
                'label' => 'Application Name',
                'validation' => 'required|string|max:255',
                'order' => 1
            ],
            [
                'key' => 'app_description',
                'value' => 'Warehouse Management System',
                'type' => 'textarea',
                'group' => 'general',
                'label' => 'Application Description',
                'validation' => 'nullable|string',
                'order' => 2
            ],

            // Appearance
            [
                'key' => 'app_logo',
                'value' => null,
                'type' => 'file',
                'group' => 'appearance',
                'label' => 'Application Logo',
                'validation' => 'nullable|image|max:2048',
                'order' => 1
            ],
            [
                'key' => 'app_icon',
                'value' => null,
                'type' => 'file',
                'group' => 'appearance',
                'label' => 'Application Icon',
                'validation' => 'nullable|image|max:2048',
                'order' => 2
            ],
            [
                'key' => 'app_favicon',
                'value' => null,
                'type' => 'file',
                'group' => 'appearance',
                'label' => 'Favicon',
                'validation' => 'nullable|image|max:2048',
                'order' => 3
            ],
            [
                'key' => 'primary_color',
                'value' => '#048001',
                'type' => 'text',
                'group' => 'appearance',
                'label' => 'Primary Color',
                'validation' => 'required|string|max:7',
                'order' => 4
            ],

            // Date & Time
            [
                'key' => 'date_format',
                'value' => 'd M Y',
                'type' => 'select',
                'group' => 'datetime',
                'label' => 'Date Format',
                'options' => [
                    'd M Y' => '15 Jun 2023',
                    'Y-m-d' => '2023-06-15',
                    'd/m/Y' => '15/06/2023',
                    'm/d/Y' => '06/15/2023'
                ],
                'validation' => 'required|string',
                'order' => 1
            ],
            [
                'key' => 'time_format',
                'value' => 'H:i',
                'type' => 'select',
                'group' => 'datetime',
                'label' => 'Time Format',
                'options' => [
                    'H:i' => '23:00',
                    'h:i A' => '11:00 PM'
                ],
                'validation' => 'required|string',
                'order' => 2
            ],
            [
                'key' => 'timezone',
                'value' => 'Asia/Jakarta',
                'type' => 'select',
                'group' => 'datetime',
                'label' => 'Timezone',
                'options' => array_combine(timezone_identifiers_list(), timezone_identifiers_list()),
                'validation' => 'required|string',
                'order' => 3
            ],

            // Order List Configuration
            [
                'key' => 'order_list_masa_aktif_days',
                'value' => '30',
                'type' => 'number',
                'group' => 'order_list',
                'label' => 'Masa Aktif Order List (Hari)',
                'validation' => 'required|integer|min:1|max:365',
                'order' => 1
            ],
            [
                'key' => 'order_list_masa_aktif_description',
                'value' => 'Masa aktif default untuk Order List baru (dalam hari)',
                'type' => 'textarea',
                'group' => 'order_list',
                'label' => 'Deskripsi Masa Aktif',
                'validation' => 'nullable|string|max:500',
                'order' => 2
            ]
        ];

        foreach ($configs as $config) {
            Config::updateOrCreate(['key' => $config['key']], $config);
        }

        return redirect()->route('configs.index')->with('success', 'Default configurations seeded successfully.');
    }
}
