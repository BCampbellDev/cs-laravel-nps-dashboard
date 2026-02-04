<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class IngestNpsAlertsRequest extends FormRequest
{
    public function authorize(): bool
    {
        // For now allow; we’ll lock this down with auth or a shared secret in a minute
        return true;
    }

    public function rules(): array
    {
        return [
            'source' => ['nullable', 'string', 'max:50'],

            // bulk ingest
            'alerts' => ['required', 'array', 'min:1'],
            'alerts.*.nps_id' => ['required', 'string', 'max:100'],
            'alerts.*.title' => ['required', 'string', 'max:255'],
            'alerts.*.park_code' => ['required', 'string', 'max:20'],
            'alerts.*.category' => ['nullable', 'string', 'max:255'],
            'alerts.*.url' => ['nullable', 'string', 'max:2048'],
            'alerts.*.last_indexed_at' => ['nullable', 'date'],
            'alerts.*.description' => ['nullable', 'string'],

            // if Node also knows WP status / post id (great for dashboard)
            'alerts.*.wp_post_id' => ['nullable', 'integer'],
            'alerts.*.wp_status' => ['nullable', 'string', 'max:50'],
        ];
    }
}
