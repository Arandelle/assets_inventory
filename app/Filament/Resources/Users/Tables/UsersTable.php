<?php

namespace App\Filament\Resources\Users\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;

use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use App\Models\User;

use Filament\Actions\BulkAction;
use Illuminate\Database\Eloquent\Collection;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('role_id')
                    ->label('Role type')
                    ->formatStateUsing(fn (string $state): string => match($state){ '1' => 'System admin', '2' => 'Admin', '3' => 'User', default => 'Unknown' }),
                TextColumn::make('email')
                    ->default('No description added'),
                TextColumn::make('deleted_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')
                    ->dateTime('F j, Y; h:i A')
                    ->sortable(),
                TextColumn::make('updated_at')
                    ->dateTime('F j, Y; h:i A')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->recordUrl(false)
            ->toolbarActions([
                
                BulkAction::make('delete')
                    ->requiresConfirmation()
                    ->authorizeIndividualRecords('delete')
                    ->action(fn (Collection $records) => $records->each->delete())
                    ->deselectRecordsAfterCompletion()
                    ->successNotificationTitle('Deleted users')
                    ->visible(fn () => auth()->user()->role_id === 1) // show only for role 1
                    ->disabled(fn () => auth()->user()->role_id !== 1) // disable for others
                    ->failureNotificationTitle(function (int $successCount, int $totalCount): string {
                        if ($successCount) {
                            return "{$successCount} of {$totalCount} users deleted";
                        }

                        return 'Failed to delete any users your not authorize to perform that action';
                    }),
        ]);
    }
}
