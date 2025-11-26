<?php

namespace App\Filament\Resources;

use App\Filament\Resources\QrCodeResource\Pages;
use App\Filament\Resources\QrCodeResource\RelationManagers;
use App\Models\QrCode;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class QrCodeResource extends Resource
{
    protected static ?string $model = QrCode::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('code')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),
                Forms\Components\TextInput::make('target_url')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('image_path')
                    ->maxLength(255),
                
                Forms\Components\Repeater::make('rules')
                    ->relationship()
                    ->schema([
                        Forms\Components\Select::make('type')
                            ->options([
                                'time' => 'Time Range (e.g. 08:00-11:00)',
                                'language' => 'Language (e.g. vi, en)',
                                'device' => 'Device (iOS, Android)',
                            ])
                            ->required(),
                        Forms\Components\TextInput::make('value')
                            ->required(),
                        Forms\Components\TextInput::make('redirect_url')
                            ->required()
                            ->url(),
                    ])
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('code')
                    ->searchable(),
                Tables\Columns\TextColumn::make('target_url')
                    ->searchable(),
                Tables\Columns\TextColumn::make('image_path')
                    ->searchable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('generate_ai_art')
                    ->label('Generate AI Art')
                    ->icon('heroicon-o-sparkles')
                    ->form([
                        Forms\Components\Textarea::make('prompt')
                            ->label('Art Prompt')
                            ->required()
                            ->helperText('Describe the style you want (e.g., "cyberpunk city, neon lights")'),
                    ])
                    ->action(function (QrCode $record, array $data) {
                        // Placeholder for AI Generation Logic
                        // In real app: Call Stable Diffusion API with $data['prompt'] and $record->code
                        
                        // Simulate success
                        \Filament\Notifications\Notification::make()
                            ->title('AI Art Generation Started')
                            ->body('Your artistic QR code is being generated based on prompt: ' . $data['prompt'])
                            ->success()
                            ->send();
                    }),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListQrCodes::route('/'),
            'create' => Pages\CreateQrCode::route('/create'),
            'edit' => Pages\EditQrCode::route('/{record}/edit'),
        ];
    }
}
