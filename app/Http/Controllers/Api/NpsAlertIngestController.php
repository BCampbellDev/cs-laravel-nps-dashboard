<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\IngestNpsAlertsRequest;
use App\Models\NpsAlert;
use Illuminate\Support\Carbon;

class NpsAlertIngestController extends Controller
{
    public function ingest(IngestNpsAlertsRequest $request)
    {
        $source = $request->input('source', 'node-gateway');
        $alerts = $request->input('alerts', []);

        $created = 0;
        $updated = 0;

        foreach ($alerts as $a) {
            $values = [
                'title'          => $a['title'],
                'park_code'      => $a['park_code'],
                'category'       => $a['category'] ?? null,
                'url'            => $a['url'] ?? null,
                'last_indexed_at'=> isset($a['last_indexed_at']) ? Carbon::parse($a['last_indexed_at']) : null,
                'description'    => $a['description'] ?? null,

                'wp_post_id'     => $a['wp_post_id'] ?? null,
                'wp_status'      => $a['wp_status'] ?? null,

                'last_synced_at' => now(),
                'sync_source'    => $source,
            ];

            NpsAlert::updateOrCreate(
                ['nps_id' => $a['nps_id']],
                $values + ['nps_id' => $a['nps_id']]
            );
        }

        return response()->json([
            'ok'      => true,
            'source'  => $source,
            'fetched' => count($alerts),
            'created' => $created,
            'updated' => $updated,
        ]);
    }
}
