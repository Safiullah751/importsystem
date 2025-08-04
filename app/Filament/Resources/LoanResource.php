<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LoanResource\Pages;
use App\Models\Customer;
use App\Models\Loan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Morilog\Jalali\Jalalian;
class LoanResource extends Resource
{
    protected static ?string $model = Loan::class;

    protected static ?string $navigationIcon = 'fas-money-bill-transfer';
    protected static ?string $navigationLabel = 'قرضه ها';
    protected static ?string $modelLabel = 'قرض';
    protected static ?string $pluralModelLabel = 'قرضه ها و رسید';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('customer_id')
                    ->label('مشتری')
                    ->options(Customer::all()->pluck('name', 'id'))
                    ->searchable()
                    ->required(),

                Forms\Components\Select::make('type')
                    ->label('نوع')
                    ->reactive()
                    ->options(['بردگی' => 'بردگی', 'رسید' => 'رسید'])
                    ->required(),

                Forms\Components\TextInput::make('amount')
                    ->label('مبلغ قرضه')
                    ->numeric()
                    ->visible(fn ($get) => $get('type') === 'بردگی'),

                Forms\Components\TextInput::make('loan_recipt')
                    ->label('مبلغ رسید')
                    ->numeric()
                    ->visible(fn ($get) => $get('type') === 'رسید'),

                Forms\Components\DatePicker::make('date')->label('تاریخ')->default(now())
            ]);
    }


    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('customer.name')->label('مشتری'),
                Tables\Columns\TextColumn::make('type')->label('نوع'),
                Tables\Columns\TextColumn::make('amount')->label('مبلغ قرضه')
                    ->formatStateUsing(fn ($state) => number_format($state)),
                Tables\Columns\TextColumn::make('loan_recipt')->label('مبلغ رسید')
                    ->formatStateUsing(fn ($state) => number_format($state)),
                Tables\Columns\TextColumn::make('reminded')->label('باقی‌مانده')
                    ->formatStateUsing(fn ($state) => number_format($state)),
                Tables\Columns\TextColumn::make('created_at')->label('تاریخ ثبت')
                    ->sortable()
                    ->formatStateUsing(fn ($state) => Jalalian::fromDateTime($state)->format('%A %d %m %Y')),
            ])
            ->filters([])
            ->actions([Tables\Actions\EditAction::make(), Tables\Actions\DeleteAction::make()])
            ->bulkActions([Tables\Actions\DeleteBulkAction::make()]);
    }


    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListLoans::route('/'),
            'create' => Pages\CreateLoan::route('/create'),
            'view' => Pages\ViewLoan::route('/{record}'),
            'edit' => Pages\EditLoan::route('/{record}/edit'),
        ];
    }
}
