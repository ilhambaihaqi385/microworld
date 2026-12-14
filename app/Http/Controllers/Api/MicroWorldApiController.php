<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Collection3D;
use App\Models\Microorganism;
use App\Models\User;
use App\Models\UserCollection;
use Illuminate\Http\Request;

class MicroWorldApiController extends Controller
{
    public function collections()
    {
        $collections = Collection3D::withCount('microorganisms')->get();

        return response()->json([
            'status' => 'ok',
            'data'   => $collections,
        ]);
    }

    public function microorganisms(Request $request)
    {
        $query = Microorganism::with('collection3D');

        if ($request->filled('collection_id')) {
            $query->where('collection_3d_id', $request->integer('collection_id'));
        }

        if ($request->filled('marker_key')) {
            $query->where('marker_key', $request->string('marker_key'));
        }

        return response()->json([
            'status' => 'ok',
            'data'   => $query->get(),
        ]);
    }

    public function recordScan(Request $request)
    {
        $data = $request->validate([
            'user_id'    => ['required', 'exists:users,id'],
            'marker_key' => ['required', 'string', 'exists:microorganisms,marker_key'],
        ]);

        $user = User::findOrFail($data['user_id']);
        $microorganism = Microorganism::where('marker_key', $data['marker_key'])->firstOrFail();
        $now = now();

        $record = UserCollection::where('user_id', $user->id)
            ->where('microorganism_id', $microorganism->id)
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
                'microorganism_id' => $microorganism->id,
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