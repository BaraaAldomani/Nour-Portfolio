<?php

declare(strict_types=1);

namespace App\Models;

use App\Support\Concerns\HasLocalizedContent;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

final class Experience extends Model
{
    use HasLocalizedContent;

    protected $fillable = [
        'key',
        'company_ar',
        'company_en',
        'role_ar',
        'role_en',
        'location_ar',
        'location_en',
        'start_date',
        'end_date',
        'is_current',
        'summary_ar',
        'summary_en',
        'highlights_ar',
        'highlights_en',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'start_date'    => 'date',
            'end_date'      => 'date',
            'is_current'    => 'boolean',
            'highlights_ar' => 'array',
            'highlights_en' => 'array',
            'sort_order'    => 'integer',
        ];
    }

    /**
     * @return array<int, string>
     */
    public function highlights(): array
    {
        return $this->localizedArray('highlights');
    }

    /**
     * Highlights as term/text pairs. In the dashboard each one is written as
     * "Team: leads and trains the kitchen team"; without a colon the whole line
     * is the text and the term is empty.
     *
     * @return array<int, array{term: string, text: string}>
     */
    public function duties(): array
    {
        return array_map(static function (string $line): array {
            $parts = explode(':', $line, 2);

            return count($parts) === 2
                ? ['term' => trim($parts[0]), 'text' => trim($parts[1])]
                : ['term' => '', 'text' => trim($line)];
        }, $this->highlights());
    }

    /**
     * "May 2026 – Present" / "مايو 2026 – حتى الآن", in the active locale.
     */
    public function period(): string
    {
        $end = $this->is_current || $this->end_date === null
            ? __('common.present')
            : $this->formatMonth($this->end_date);

        return $this->formatMonth($this->start_date).' – '.$end;
    }

    private function formatMonth(?Carbon $date): string
    {
        // "F Y" keeps Western digits in both languages.
        return $date?->locale(app()->getLocale())->translatedFormat('F Y') ?? '';
    }
}
