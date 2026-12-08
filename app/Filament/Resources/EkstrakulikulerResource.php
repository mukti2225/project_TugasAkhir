<?php

namespace App\Filament\Resources;

use App\Filament\Resources\EkstrakulikulerResource\Pages;
use App\Filament\Resources\EkstrakulikulerResource\RelationManagers;
use App\Models\Ekstrakulikuler;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class EkstrakulikulerResource extends Resource
{
    protected static ?string $model = Ekstrakulikuler::class;

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationIcon = 'heroicon-o-trophy';

    protected static ?string $navigationGroup = 'Kesiswaan';

    protected static ?string $navigationLabel = 'Ekstrakurikuler';

    protected static ?string $pluralModelLabel = 'Daftar Ekstrakurikuler';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Data Ekstrakurikuler')
                    ->description('Kelola kegiatan ekstrakurikuler sekolah')
                    ->icon('heroicon-o-trophy')
                    ->schema([
                        Forms\Components\TextInput::make('nama')
                            ->label('Nama Ekstrakurikuler')
                            ->required()
                            ->placeholder('Contoh: Basket')
                            ->prefixIcon('heroicon-m-trophy')
                            ->maxLength(255)
                            ->columnSpanFull(),

                        Forms\Components\FileUpload::make('foto')
                            ->label('Foto Ekstrakurikuler')
                            ->image()
                            ->imageEditor()
                            ->required()
                            ->disk('cms_media')
                            ->directory('ekstrakulikuler-fotos')
                            ->acceptedFileTypes([
                                'image/*',
                            ])
                            ->panelLayout('compact')
                            ->removeUploadedFileButtonPosition('right')
                            ->uploadButtonPosition('left')
                            ->openable()
                            ->downloadable()
                            ->helperText('Upload foto kegiatan ekstrakurikuler')
                            ->columnSpanFull(),
                        Forms\Components\Grid::make(2)
                        ->schema([
                            Forms\Components\Select::make('kategori')
                                ->label('Kategori')
                                ->options([
                                    'Olahraga'  => 'Olahraga',
                                    'Seni'      => 'Seni',
                                    'Akademik'  => 'Akademik',
                                    'Pramuka'   => 'Pramuka',
                                    'Ekskul'    => 'Ekskul',
                                ])
                                ->preload()
                                ->native(false)
                                ->placeholder('Pilih kategori'),

                            Forms\Components\TextInput::make('jadwal')
                                ->label('Jadwal')
                                ->placeholder('Senin & Rabu, 15.00 - 17.00')
                                ->prefixIcon('heroicon-m-calendar-days')
                                ->maxLength(255),
                        ]),

                    Forms\Components\TextInput::make('whatsapp_number')
                        ->label('Nomor WhatsApp Tanya Info / Gabung')
                        ->tel()
                        ->placeholder('6281234567890')
                        ->helperText('Gunakan kode negara tanpa tanda + atau spasi. Jika kosong, tombol tetap menuju halaman Kontak.')
                        ->regex('/^[1-9][0-9]{7,14}$/')
                        ->maxLength(15)
                        ->columnSpanFull(),

                    Forms\Components\Textarea::make('deskripsi')
                        ->label('Deskripsi')
                        ->placeholder('Tuliskan deskripsi singkat kegiatan ekstrakurikuler...')
                        ->rows(5)
                        ->columnSpanFull(),
                ])
                ->columns(1)
                ->collapsible(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('foto')
                    ->disk('cms_media')
                    ->label('')
                    ->square()
                    ->size(100)
                    ->defaultImageUrl(asset('img/logo/ARH.png')),

                Tables\Columns\TextColumn::make('nama')
                    ->label('Ekstrakurikuler')
                    ->searchable()
                    ->sortable()
                    ->weight('semibold')
                    ->lineClamp(2)
                    ->description(fn ($record) =>
                        'Ditambahkan ' .
                        $record->created_at?->diffForHumans()
                    ),
                Tables\Columns\BadgeColumn::make('kategori')
                    ->label('Kategori')
                    ->colors([
                        'success'  => 'Olahraga',
                        'warning'  => 'Seni',
                        'info'     => 'Akademik',
                        'primary'  => 'Pramuka',
                        'secondary'=> 'Ekskul',
                    ]),

                Tables\Columns\TextColumn::make('jadwal')
                    ->label('Jadwal')
                    ->searchable()
                    ->icon('heroicon-m-calendar-days')
                    ->placeholder('-'),

                Tables\Columns\TextColumn::make('deskripsi')
                    ->label('Deskripsi')
                    ->limit(50)
                    ->tooltip(fn ($record) => $record->deskripsi)
                    ->placeholder('-')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->actions([
                Tables\Actions\ViewAction::make()
                    ->iconButton(),
                Tables\Actions\EditAction::make()
                    ->iconButton(),
                Tables\Actions\DeleteAction::make()
                    ->iconButton(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])

            ->emptyStateHeading('Belum ada ekstrakurikuler')
            ->emptyStateDescription('Tambahkan kegiatan ekstrakurikuler sekolah.')
            ->emptyStateIcon('heroicon-o-trophy');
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
            'index' => Pages\ListEkstrakulikulers::route('/'),
            'create' => Pages\CreateEkstrakulikuler::route('/create'),
            'edit' => Pages\EditEkstrakulikuler::route('/{record}/edit'),
        ];
    }
}
