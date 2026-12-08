<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PengumumanResource\Pages;
use App\Models\Pengumuman;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class PengumumanResource extends Resource
{
    protected static ?string $model = Pengumuman::class;

    protected static ?string $navigationIcon = 'heroicon-o-megaphone';
    
    protected static ?string $navigationLabel = 'Pengumuman';
    protected static ?string $modelLabel = 'Pengumuman';
    protected static ?string $pluralModelLabel = 'Pengumuman';
    protected static ?int $navigationSort = 2;
    protected static ?string $navigationGroup = 'Berita';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Pengumuman')
                    ->description('Kelola judul dan identitas pengumuman sekolah')
                    ->icon('heroicon-o-megaphone')
                    ->schema([
                        Forms\Components\TextInput::make('judul')
                            ->label('Judul Pengumuman')
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(
                                fn ($state, callable $set) =>
                                $set('slug', Str::slug($state))
                            )
                            ->placeholder('Contoh: Jadwal Asesmen Akhir Semester Genap')
                            ->prefixIcon('heroicon-m-megaphone')
                            ->maxLength(255)
                            ->columnSpanFull(),

                        Forms\Components\TextInput::make('slug')
                            ->label('Slug URL')
                            ->required()
                            ->readOnly()
                            ->unique(
                                Pengumuman::class,
                                'slug',
                                ignoreRecord: true
                            )
                            ->prefixIcon('heroicon-m-link')
                            ->helperText('Slug dibuat otomatis dari judul')
                            ->columnSpanFull(),
                    ]),

                Forms\Components\Section::make('Isi & Berkas Pengumuman')
                    ->description('Tuliskan isi pengumuman dan lampirkan berkas jika diperlukan')
                    ->icon('heroicon-o-document-text')
                    ->schema([
                        Forms\Components\RichEditor::make('deskripsi')
                            ->label('Isi Pengumuman')
                            ->placeholder('Tuliskan rincian pemberitahuan pengumuman di sini...')
                            ->toolbarButtons([
                                'bold',
                                'italic',
                                'underline',
                                'strike',
                                'bulletList',
                                'orderedList',
                                'h2',
                                'h3',
                                'link',
                                'undo',
                                'redo',
                            ])
                            ->columnSpanFull(),

                        Forms\Components\FileUpload::make('file_pdf')
                            ->label('Berkas Lampiran PDF (Opsional)')
                            ->acceptedFileTypes([
                                'application/pdf',
                            ])
                            ->disk('cms_media')
                            ->directory('pengumuman/pdf')
                            ->helperText('Unggah berkas PDF surat edaran / lampiran resmi')
                            ->downloadable()
                            ->openable()
                            ->previewable(false)
                            ->maxSize(1024 * 10),

                        Forms\Components\Hidden::make('user_id')
                            ->default(fn () => auth()->id()),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('judul')
                    ->label('Pengumuman')
                    ->searchable()
                    ->sortable()
                    ->weight('semibold')
                    ->wrap()
                    ->description(fn ($record) =>
                        Str::limit(strip_tags($record->deskripsi), 80)
                    ),

                Tables\Columns\IconColumn::make('file_pdf')
                    ->label('Lampiran PDF')
                    ->boolean()
                    ->trueIcon('heroicon-o-document-arrow-down')
                    ->falseIcon('heroicon-o-minus')
                    ->trueColor('success')
                    ->falseColor('gray'),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dipublikasi')
                    ->dateTime('d M Y, H:i')
                    ->sortable()
                    ->color('gray'),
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
            ->emptyStateHeading('Belum ada pengumuman')
            ->emptyStateDescription('Tambahkan pengumuman sekolah baru melalui tombol di atas.')
            ->emptyStateIcon('heroicon-o-megaphone');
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
            'index' => Pages\ListPengumumen::route('/'),
            'create' => Pages\CreatePengumuman::route('/create'),
            'edit' => Pages\EditPengumuman::route('/{record}/edit'),
        ];
    }
}
