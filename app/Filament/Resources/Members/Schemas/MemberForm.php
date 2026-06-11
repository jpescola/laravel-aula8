<?php

namespace App\Filament\Resources\Members\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class MemberForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('firstname')->label('Nome')->required(),
                TextInput::make('lastname')->label('Sobrenome')->required(),
                Select::make('plan_id')->relationship('plan', 'name')->label('Plano'),
                FileUpload::make('photo')->image()->directory('members')->disk('public')->label('Foto'),
            ]);
    }
}
