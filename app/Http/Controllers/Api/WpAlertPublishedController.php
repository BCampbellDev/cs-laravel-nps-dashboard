<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\NpsAlert;

class WpAlertPublishedController extends Controller
{
    public function handle(Request $request)
    {
        $data = $request->validate([
            'nps_id'     => ['required', 'string'],
            'wp_post_id' => ['required', 'integer'],
            'wp_status'  => ['required', 'string'],   // e.g. "publish"
            'wp_url'     => ['nullable', 'string'],
            'published_at' => ['nullable', 'string'], // optional
        ]);

        $alert = NpsAlert::where('nps_id', $data['nps_id'])->first();

        // If the alert isn't in Laravel yet, create it minimally (optional, but makes webhook robust)
        if (! $alert) {
            $alert = NpsAlert::create([
                'nps_id' => $data['nps_id'],
                'title' => '(unknown - created by webhook)',
                'park_code' => 'unknown',
            ]);
        }

        $alert->fill([
            'wp_post_id'     => $data['wp_post_id'],
            'wp_status'      => $data['wp_status'],
            'last_synced_at' => now(),
            'sync_source'    => 'wp-webhook',
        ])->save();

        return response()->json([
            'ok' => true,
            'nps_id' => $alert->nps_id,
            'wp_post_id' => $alert->wp_post_id,
            'wp_status' => $alert->wp_status,
        ]);
    }
}
