<?php

declare(strict_types=1);

namespace App\Models;

use App\Support\Concerns\HasLocalizedContent;
use Illuminate\Database\Eloquent\Model;

final class EducationItem extends Model
{
    use HasLocalizedContent;

    protected $fillable = [
        'key',
        'institution_ar',
        'institution_en',
        'credential_ar',
        'credential_en',
        'field_ar',
        'field_en',
        'grade_ar',
        'grade_en',
        'completed_on',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'completed_on' => 'date',
            'sort_order'   => 'integer',
        ];
    }

    /**
     * "B.Sc. in Hotel Management" / "بكالوريوس في إدارة الفنادق".
     */
    public function title(): string
    {
        $field = $this->localized('field');

        return $field === ''
            ? $this->localized('credential')
            : __('common.degree', ['credential' => $this->localized('credential'), 'field' => $field]);
    }

    public function institutionLine(): string
    {
        $grade = $this->localized('grade');

        return $grade === ''
            ? $this->localized('institution')
            : __('common.institution_line', ['institution' => $this->localized('institution'), 'grade' => $grade]);
    }
}
