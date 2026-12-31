<?php

declare(strict_types=1);

namespace App\Filament\Resources\Skills\Schemas;

use App\Enums\SkillCategory;
use App\Filament\Support\BilingualFields;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SkillForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Classification')
                    ->columns(3)
                    ->schema([
                        BilingualFields::key(),

                        Select::make('category')
                            ->label('Category')
                            ->required()
                            ->options(SkillCategory::class)
                            ->helperText('For sorting in the dashboard only.'),

                        Select::make('level')
                            ->label('Level')
                            ->required()
                            ->options([1 => '1', 2 => '2', 3 => '3', 4 => '4', 5 => '5'])
                            ->default(4)
                            ->helperText('For the dashboard only; not shown on the site.'),
                    ]),

                BilingualFields::text('name', 'Name'),
                BilingualFields::textarea('description', 'What he does', rows: 2)
                    ->description('Leave both empty to keep the skill off the public page.'),
                BilingualFields::text('applied', 'Where he applied it', required: false),
            ]);
    }
}
