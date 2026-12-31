<?php

declare(strict_types=1);

namespace App\Filament\Pages\Settings;

use App\Filament\Support\BilingualFields;
use BackedEnum;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class HomeSettings extends SettingsPage
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedHome;

    protected static string|UnitEnum|null $navigationGroup = 'Settings';

    protected static ?int $navigationSort = 4;

    protected static ?string $title = 'Home page';

    public static function group(): string
    {
        return 'home';
    }

    public function formSchema(): array
    {
        return [
            Tabs::make('Home')
                ->columnSpanFull()
                ->tabs([
                    Tab::make('Hero')->schema([
                        BilingualFields::text('hero_eyebrow', 'Eyebrow', required: false),
                        BilingualFields::textarea('hero_lead', 'Lead paragraph', rows: 3),
                        BilingualFields::text('hero_cta', 'Primary button', required: false),
                        BilingualFields::text('hero_cta_alt', 'Secondary button', required: false),
                    ]),

                    Tab::make('Headline number')->schema([
                        TextInput::make('progress_number')
                            ->label('Number')
                            ->maxLength(8),
                        BilingualFields::text('progress_unit', 'Unit', required: false),
                        BilingualFields::text('progress_title', 'Title', required: false),
                        BilingualFields::textarea('progress_body', 'Body', rows: 2),
                    ]),

                    Tab::make('Closing call to action')->schema([
                        BilingualFields::text('cta_title', 'Title', required: false),
                        BilingualFields::textarea('cta_body', 'Body', rows: 2),
                        BilingualFields::text('cta_button', 'WhatsApp button', required: false),
                    ]),
                ]),
        ];
    }
}
