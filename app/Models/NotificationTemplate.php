<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NotificationTemplate extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'channel',
        'subject',
        'body',
        'dlt_template_id',
        'language',
        'variables',
        'is_active',
    ];

    protected $casts = [
        'variables' => 'array',
        'is_active' => 'boolean',
    ];

    /**
     * Render the template body with provided variable values.
     */
    public function renderBody(array $variables = []): string
    {
        $rendered = $this->body;
        foreach ($variables as $key => $val) {
            $rendered = str_replace('{' . $key . '}', (string) $val, $rendered);
        }
        return $rendered;
    }

    /**
     * Render the subject with provided variable values.
     */
    public function renderSubject(array $variables = []): string
    {
        $rendered = $this->subject ?? '';
        foreach ($variables as $key => $val) {
            $rendered = str_replace('{' . $key . '}', (string) $val, $rendered);
        }
        return $rendered;
    }

    /**
     * Find any required variables that are missing.
     */
    public function getMissingVariables(array $providedVariables): array
    {
        $expected = $this->variables ?? [];
        $missing = [];
        foreach ($expected as $var) {
            if (!array_key_exists($var, $providedVariables) || $providedVariables[$var] === null || $providedVariables[$var] === '') {
                $missing[] = $var;
            }
        }
        return $missing;
    }
}
