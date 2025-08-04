<?php

namespace App\Filament\Resources;

use App\Filament\Resources\WarehouseResource\Pages;
use App\Models\Inventory;
use App\Models\Warehouse;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Morilog\Jalali\Jalalian;

class WarehouseResource extends Resource
{
    protected static ?string $model = Warehouse::class;

    protected static ?string $navigationIcon = 'polaris-inventory-icon';
    protected static ?string $navigationLabel = 'موجودی دوکان';
    protected static ?string $modelLabel = 'موجودی دوکان';
    protected static ?string $pluralModelLabel = 'موجودی';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('barcode')
            ->label('بارکد جنس')
            ->live()
            ->debounce(500)
            ->extraAttributes([
                'onkeydown' => "if(event.key === 'Enter'){ event.preventDefault(); return false; }",
            ])
            ->afterStateUpdated(function ($state, callable $set) {
                if (!$state) return;
        
                $state = self::convertFarsiNumbersToEnglish($state);
                $set('barcode', $state);
        
                $product = Inventory::where('barcode', $state)->first();
                if ($product) {
                    $set('name', $product->name);
                    $set('unit', $product->unit);
                    $set('brand', $product->brand);
                    $set('currency', $product->currency);
                    $set('price', $product->price);
                    $set('big_unit_price', $product->big_unit_price);
                    $set('big_quantity', $product->big_quantity);
                    $set('retail_price', $product->retail_price);
                    $set('big_whole_price', $product->big_whole_price);
                    $set('import_date', $product->import_date);

                } else {
                    $set('name', '');
                    $set('unit', '');
                    $set('brand', '');
                    $set('currency', '');
                    $set('price', null);
                    $set('big_unit_price', null);
                    $set('big_quantity', null);
                    $set('retail_price', null);
                    $set('big_whole_price', null);
                }
            }),
        

            Forms\Components\TextInput::make('name')
                ->label('نام جنس')
                ->required(),

            Forms\Components\Select::make('unit')
                ->label('واحد')
                ->required()
                ->options([
                    'دانه' => 'دانه',
                    'بسته' => 'بسته',
                    'کارتن' => 'کارتن',
                ])
                ->reactive()
                ->afterStateUpdated(function (callable $set, $state, callable $get) {
                    $quantity = $get('quantity') ?? 0;
                    $bigQuantity = $get('big_quantity') ?? 1;
                    $bigUnitPrice = $get('big_unit_price') ?? 0;
                    $price = $get('price') ?? 0;

                    if (in_array($state, ['بسته', 'کارتن'])) {
                        $set('all_exist_number', $quantity * $bigQuantity);
                        $set('total_price', $bigUnitPrice * $quantity);
                        if ($bigQuantity != 0) {
                            $set('price', round($bigUnitPrice / $bigQuantity, 2));
                        }
                    } else {
                        $set('all_exist_number', $quantity);
                        $set('total_price', $price * $quantity);
                    }
                }),

            Forms\Components\TextInput::make('quantity')
                ->label('تعداد برداشت از گدام بر حسب بسته یا کارتن')
                ->required()
                ->numeric()
                ->debounce(500)
                ->afterStateUpdated(function (callable $set, $state, callable $get) {
                    $unit = $get('unit');
                    $bigQuantity = $get('big_quantity') ?? 1;
                    $bigUnitPrice = $get('big_unit_price') ?? 0;
                    $price = $get('price') ?? 0;

                    if (in_array($unit, ['بسته', 'کارتن'])) {
                        $set('all_exist_number', $state * $bigQuantity);
                        $set('total_price', $bigUnitPrice * $state);
                    } else {
                        $set('all_exist_number', $state);
                        $set('total_price', $price * $state);
                    }
                }),

                Forms\Components\TextInput::make('big_quantity')
                ->label('تعداد هر بسته یا کارتن (به عدد)')
                ->required()
                ->numeric()
                ->visible(fn ($get) => in_array($get('unit'), ['بسته', 'کارتن']))
                ->reactive()
                ->afterStateUpdated(function (callable $set, $state, callable $get) {
                    $quantity = $get('quantity') ?? 0;
                    $bigUnitPrice = $get('big_unit_price') ?? 0;

                    $set('all_exist_number', $quantity * $state);
                    if ($state != 0) {
                        $set('price', round($bigUnitPrice / $state, 2));
                    }
                }),

            Forms\Components\TextInput::make('currency')
                ->label('ارز خرید جنس')
                ->required(),

            Forms\Components\TextInput::make('big_unit_price')
                ->label('قیمت کل بسته یا کارتن')
                ->required()
                ->numeric()
                ->reactive()
                ->afterStateUpdated(function (callable $set, $state, callable $get) {
                    $quantity = $get('quantity') ?? 0;
                    $bigQuantity = $get('big_quantity') ?? 1;

                    if ($bigQuantity != 0) {
                        $set('price', round($state / $bigQuantity, 2));
                    }
                    $set('total_price', $state * $quantity);
                    $set('all_exist_number', $quantity * $bigQuantity);
                }),

            Forms\Components\TextInput::make('all_exist_number')
                ->label('موجودی به عدد')
                ->required()
                ->numeric(),

            Forms\Components\TextInput::make('price')
                ->label('قیمت خرید فی دانه')
                ->required()
                ->numeric()
                ->reactive()
                ->afterStateUpdated(function (callable $set, $state, callable $get) {
                    $unit = $get('unit');
                    $quantity = $get('quantity') ?? 0;

                    if (!in_array($unit, ['بسته', 'کارتن'])) {
                        $set('total_price', $state * $quantity);
                        $set('all_exist_number', $quantity);
                    }
                }),

            Forms\Components\TextInput::make('total_price')
                ->label('قیمت مجموعه کل بسته یا کارتن ها')
                ->required()
                ->numeric()
                ->disabled()
                ->dehydrated(),

            Forms\Components\TextInput::make('retail_price')
                ->label('قیمت فروش پرچون هر دانه')
                ->required()
                ->numeric(),


            Forms\Components\TextInput::make('big_whole_price')
                ->label('قیمت فروش عمده هر کارتن یا بسته')
                ->required()
                ->numeric(),

            Forms\Components\TextInput::make('brand')
                ->label('ساخت کشور')
                ->required(),

            Forms\Components\DatePicker::make('import_date')
                ->label('تاریخ وارد جنس')
                ->jalali(),

            Forms\Components\FileUpload::make('product_image')
                ->label('عکس محصول')
                ->image()
                ->directory('uploads/Product_image')
                ->visibility('public')
                ->optimize('webp')
                ->resize(50),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('barcode')->label('بارکد')->numeric()->sortable(),
            Tables\Columns\TextColumn::make('name')->label('نام جنس')->searchable(),
            Tables\Columns\TextColumn::make('quantity')->label('تعداد بسته یا کارتن')->numeric()->sortable(),
            Tables\Columns\TextColumn::make('unit')->label('نوع بسته بندی')->searchable(),
            Tables\Columns\TextColumn::make('price')->label('قیمت فی دانه')->numeric()->sortable(),
            Tables\Columns\TextColumn::make('all_exist_number')->label('موجودی به دانه')->searchable(),
            Tables\Columns\TextColumn::make('total_price')->label('قیمت مجموع کل بسته یا کارتن')->numeric()->sortable(),
            Tables\Columns\TextColumn::make('currency')->label('نوع ارز خرید')->searchable(),
            Tables\Columns\TextColumn::make('retail_price')->label('قیمت پرچون')->numeric()->sortable(),
            Tables\Columns\TextColumn::make('brand')->label('ساخت کشور')->searchable(),
            Tables\Columns\ImageColumn::make('product_image')->label('عکس محصول'),
            Tables\Columns\TextColumn::make('created_at')->label('تاریخ ثبت')
                ->sortable()
                ->formatStateUsing(fn ($state) => Jalalian::fromDateTime($state)->format('%A %d %m %Y')),
            Tables\Columns\TextColumn::make('updated_at')->label('تاریخ بروزرسانی')->sortable()->toggleable(true),
        ])
        ->actions([
            Tables\Actions\ViewAction::make(),
            Tables\Actions\EditAction::make(),
        ])
        ->bulkActions([
            Tables\Actions\DeleteBulkAction::make(),
        ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListWarehouses::route('/'),
            'create' => Pages\CreateWarehouse::route('/create'),
            'view' => Pages\ViewWarehouse::route('/{record}'),
            'edit' => Pages\EditWarehouse::route('/{record}/edit'),
        ];
    }
    
    private static function convertFarsiNumbersToEnglish(string $input): string
    {
        $farsiDigits = ['۰','۱','۲','۳','۴','۵','۶','۷','۸','۹'];
        $englishDigits = ['0','1','2','3','4','5','6','7','8','9'];
        return str_replace($farsiDigits, $englishDigits, $input);
    }
}
