<?php

namespace App\Filament\Resources\Members\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Actions\ExportBulkAction;
use App\Filament\Exports\MemberExporter;
use Filament\Tables\Filters\SelectFilter;

class MembersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('firstname')->label('Nome')->searchable()->sortable(),
                TextColumn::make('lastname')->label('Sobrenome')->searchable()->sortable(),
                TextColumn::make('plan.name')->label('Plano')->searchable()->sortable(),
                ImageColumn::make('photo')->disk('public')->circular()->label('Foto'),
            ])
            ->filters([
                SelectFilter::make('plan')
                    ->relationship('plan', 'name'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ExportBulkAction::make()->exporter(MemberExporter::class),
                ]),
            ]);
    }
}
