<?php

namespace App\Filament\Resources\Orders\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class OrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('Order ID')
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('Order Date')
                    ->date('dd-M-Y')
                    ->sortable(),
                TextColumn::make('client_name')
                    ->searchable(),
                TextColumn::make('client_contact')
                    ->searchable(),
                TextColumn::make('sub_total')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('discount')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('grand_total')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('paid')
                    ->numeric()
                    ->sortable(),

                TextColumn::make('payment_type')
                    ->formatStateUsing(fn($state) => match ($state) {
                        1 => 'Online',
                        2 => 'Cash',
                        3 => 'Mix',
                        default => $state,
                    })
                    ->sortable(),
                BadgeColumn::make('due')
                    ->label('Payment Status')
                    ->formatStateUsing(fn($state) => $state <= 0 ? 'Complete' : 'Incomplete ₹' . number_format($state, 2))
                    ->color(fn($state) => $state <= 0 ? 'success' : 'danger')
                    ->sortable(),
                TextColumn::make('gstn')
                    ->searchable()
                    ->label('GSTN'),

                TextColumn::make('user.name')
                    ->label('User')
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
