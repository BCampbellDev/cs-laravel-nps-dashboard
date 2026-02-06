<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Enums\WpPostStatus;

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

            // allow empty array for testing
            'alerts' => ['present', 'array'],

            // only validate item fields if items exist
            'alerts.*.nps_id'          => ['required', 'string'],
            'alerts.*.title'           => ['required', 'string'],
            'alerts.*.park_code'       => ['required', 'string'],
            'alerts.*.category'        => ['nullable', 'string'],
            'alerts.*.url'             => ['nullable', 'url'],
            'alerts.*.last_indexed_at' => ['nullable', 'date'],
            'alerts.*.description'     => ['nullable', 'string'],

            // optional sync fields from WP
            'alerts.*.wp_post_id'      => ['nullable', 'integer'],
            'alerts.*.wp_status'       => ['nullable', 'string', Rule::in(WpPostStatus::knownValues())],
        ];
    }
}
