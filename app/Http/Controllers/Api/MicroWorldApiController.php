<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Collection3D;
use App\Models\Microorganism;
use App\Models\User;
use App\Models\UserCollection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class MicroWorldApiController extends Controller
{
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $loginValue = trim($credentials['email']);
        $password   = (string) $credentials['password'];

        $user = User::where('email', $loginValue)
            ->orWhere('name', $loginValue)
            ->first();

        if (! $user || ! Hash::check($password, $user->password)) {
            return response()->json([
                'success' => false,
                'status'  => 'error',
                'message' => 'Email atau password salah.',
            ], 401);
        }

        return response()->json([
            'success' => true,
            'status'  => 'ok',
            'message' => 'Login berhasil.',
            'data'    => [
                'user' => [
                    'id'    => $user->id,
                    'name'  => $user->name,
                    'email' => $user->email,
                ],
            ],
        ], 200);
    }

    public function collections()
    {
        return response()->json([
            'status' => 'ok',
            'data'   => Collection3D::withCount('microorganisms')->orderBy('title')->get(),
        ]);
    }

    public function microorganisms(Request $request)
    {
        $query = Microorganism::with('collection3D')->orderBy('id');

        if ($request->filled('collection_id')) {
            $query->where('collection_3d_id', $request->integer('collection_id'));
        }

        if ($request->filled('collection')) {
            $colName = trim((string) $request->query('collection'));
            $query->whereHas('collection3D', function ($q) use ($colName) {
                $q->where('title', 'like', $colName)
                  ->orWhere('slug', 'like', $colName);
            });
        }

        if ($request->filled('marker_key')) {
            $query->where('marker_key', (string) $request->query('marker_key'));
        }

        $unlockedIds = [];
        $scanMap = [];

        if ($request->filled('user_id')) {
            $records = UserCollection::where('user_id', $request->integer('user_id'))->get();
            foreach ($records as $rec) {
                if ($rec->is_completed || $rec->scan_count > 0) {
                    $unlockedIds[] = $rec->microorganism_id;
                }
                $scanMap[$rec->microorganism_id] = [
                    'scan_count'      => $rec->scan_count,
                    'last_scanned_at' => $rec->last_scanned_at,
                ];
            }
        }

        $items = $query->get()->map(function ($m) use ($unlockedIds, $scanMap) {
            $isUnlocked = in_array($m->id, $unlockedIds, true);

            return [
                'id'             => $m->id,
                'collection_id'  => $m->collection_3d_id,
                'collection'     => $m->collection3D?->title,
                'name'           => $m->name,
                'short_desc'     => $m->summary ?? 'Desc',
                'full_desc'      => $m->summary ?? '',
                'morphology'     => $m->morphology,
                'classification' => $m->classification,
                'role_or_impact' => $m->role_or_impact,
                'marker_key'     => $m->marker_key,
                'image_url'      => $m->photo_3d_url,
                'is_unlocked'    => $isUnlocked,
                'scan_count'     => $scanMap[$m->id]['scan_count'] ?? 0,
            ];
        });

        return response()->json([
            'status' => 'ok',
            'data'   => $items,
        ]);
    }

    public function recordScan(Request $request)
    {
        $data = $request->validate([
            'user_id'    => ['required', 'exists:users,id'],
            'marker_key' => ['required', 'string', 'exists:microorganisms,marker_key'],
        ]);

        $user = User::findOrFail($data['user_id']);
        $micro = Microorganism::where('marker_key', $data['marker_key'])->firstOrFail();
        $now = now();

        $record = UserCollection::where('user_id', $user->id)
            ->where('microorganism_id', $micro->id)
            ->first();

        if ($record) {
            $record->update([
                'is_completed'    => true,
                'scan_count'      => $record->scan_count + 1,
                'last_scanned_at' => $now,
            ]);
        } else {
            $record = UserCollection::create([
                'user_id'          => $user->id,
                'microorganism_id' => $micro->id,
                'is_completed'     => true,
                'scan_count'       => 1,
                'first_scanned_at' => $now,
                'last_scanned_at'  => $now,
            ]);
        }

        return response()->json([
            'status' => 'ok',
            'data'   => $record->load('microorganism'),
        ]);
    }
}