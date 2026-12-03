<?php

namespace App\Filament\Resources\Products\Schemas;

use App\Models\Product;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Grid::make(1)
                    ->columnSpan(2)
                    ->schema([
                        Section::make('Información')
                            ->columns(2)
                            ->schema([
                                TextInput::make('name')
                                    ->label('Nombre')
                                    ->required()
                                    ->maxLength(255)
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(function (Get $get, Set $set, ?string $state, string $operation): void {
                                        if ($operation === 'create' || blank($get('slug'))) {
                                            $set('slug', Str::slug((string) $state));
                                        }
                                    }),
                                TextInput::make('slug')
                                    ->label('URL (slug)')
                                    ->required()
                                    ->unique(ignoreRecord: true)
                                    ->maxLength(255),
                                Select::make('category')
                                    ->label('Categoría')
                                    ->options(fn (): array => Product::query()->distinct()->orderBy('category')->pluck('category', 'category')->all())
                                    ->searchable()
                                    ->createOptionForm([TextInput::make('category')->label('Nueva categoría')->required()])
                                    ->createOptionUsing(fn (array $data): string => $data['category'])
                                    ->required(),
                                Select::make('steel')
                                    ->label('Acero')
                                    ->options(fn (): array => Product::query()->distinct()->orderBy('steel')->pluck('steel', 'steel')->all())
                                    ->searchable()
                                    ->createOptionForm([TextInput::make('steel')->label('Nuevo acero')->required()])
                                    ->createOptionUsing(fn (array $data): string => $data['steel'])
                                    ->required(),
                                TextInput::make('short_description')
                                    ->label('Descripción corta')
                                    ->required()
                                    ->maxLength(255)
                                    ->columnSpanFull(),
                                Textarea::make('description')
                                    ->label('Descripción')
                                    ->required()
                                    ->rows(5)
                                    ->columnSpanFull(),
                            ]),
                        Section::make('Especificaciones técnicas')
                            ->schema([
                                KeyValue::make('specs')
                                    ->hiddenLabel()
                                    ->keyLabel('Característica')
                                    ->valueLabel('Valor')
                                    ->addActionLabel('Añadir característica'),
                            ]),
                        Section::make('Multimedia')
                            ->columns(2)
                            ->schema([
                                FileUpload::make('image')
                                    ->label('Imagen')
                                    ->image()
                                    ->disk('web')
                                    ->directory('images/products')
                                    ->maxSize(5120),
                                FileUpload::make('video')
                                    ->label('Vídeo (MP4)')
                                    ->disk('web')
                                    ->directory('videos/products')
                                    ->acceptedFileTypes(['video/mp4'])
                                    ->maxSize(51200),
                            ]),
                    ]),
                Grid::make(1)
                    ->columnSpan(1)
                    ->schema([
                        Section::make('Precio e inventario')
                            ->schema([
                                TextInput::make('price')
                                    ->label('Precio')
                                    ->required()
                                    ->numeric()
                                    ->minValue(0)
                                    ->step(0.01)
                                    ->suffix('€'),
                                TextInput::make('stock')
                                    ->label('Stock')
                                    ->required()
                                    ->integer()
                                    ->minValue(0)
                                    ->default(0),
                            ]),
                        Section::make('Visibilidad')
                            ->schema([
                                Toggle::make('is_active')
                                    ->label('Visible en la tienda')
                                    ->default(true),
                                Toggle::make('is_featured')
                                    ->label('Destacado en portada'),
                                TextInput::make('tag')
                                    ->label('Etiqueta')
                                    ->placeholder('Nuevo, Oferta, Más vendido…')
                                    ->maxLength(30),
                            ]),
                    ]),
            ]);
    }
}
