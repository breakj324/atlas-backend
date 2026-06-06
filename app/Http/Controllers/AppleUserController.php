<?php

namespace App\Http\Controllers;

use App\Models\AppleUser;
use Illuminate\Http\Request;

class AppleUserController extends Controller
{
    public function index()
    {
        return response()->json(AppleUser::all());
    }

    public function show($id)
    {
        $user = AppleUser::find($id);
        
        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        return response()->json($user);
    }

    public function store(Request $request)
    {
        $request->validate([
            'id' => 'required|string',
            'chances' => 'required|integer',
            'company' => 'nullable|string'
        ]);

        $id = trim($request->input('id'));
        $chances = (int)$request->input('chances');
        $company = $request->input('company', 'melbet');

        $user = AppleUser::find($id);

        if ($user) {
            $user->chances += $chances;
            $user->company = $company;
            $user->save();
        } else {
            $user = AppleUser::create([
                'id' => $id,
                'chances' => $chances,
                'company' => $company
            ]);
        }

        return response()->json($user);
    }

    public function consume($id)
    {
        $user = AppleUser::find($id);

        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        if ($user->chances <= 0) {
            return response()->json(['message' => 'No chances left'], 400);
        }

        $user->chances -= 1;
        $user->save();

        return response()->json($user);
    }

    public function destroy($id)
    {
        $user = AppleUser::find($id);

        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        $user->delete();

        return response()->json(['message' => 'User deleted successfully']);
    }

    public function bulkStore(Request $request)
    {
        $users = $request->input('users', []);
        
        // Use a transaction to ensure atomic synchronization
        \Illuminate\Support\Facades\DB::transaction(function () use ($users) {
            AppleUser::truncate();
            foreach ($users as $u) {
                if (empty($u['id'])) continue;
                AppleUser::create([
                    'id' => trim($u['id']),
                    'chances' => (int)$u['chances'],
                    'company' => $u['company'] ?? 'melbet'
                ]);
            }
        });

        return response()->json(['message' => 'Synced successfully']);
    }
}
