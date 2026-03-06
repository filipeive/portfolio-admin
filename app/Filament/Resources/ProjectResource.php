<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProjectResource\Pages;
use App\Models\Project;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ProjectResource extends Resource
{
    protected static ?string $model = Project::class;

    protected static ?string $navigationIcon = 'heroicon-o-rocket-launch';

    protected static ?string $navigationLabel = 'Projetos';

    protected static ?string $modelLabel = 'Projeto';

    protected static ?string $pluralModelLabel = 'Projetos';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informações Gerais')
                    ->schema([
                        Forms\Components\TextInput::make('title')
                            ->label('Título')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\Textarea::make('description')
                            ->label('Descrição')
                            ->required()
                            ->columnSpanFull(),
                        Forms\Components\TextInput::make('technologies')
                            ->label('Tecnologias (ex: Laravel, Vue, MySQL)')
                            ->maxLength(255),
                    ]),
                Forms\Components\Section::make('Links e Visualização')
                    ->schema([
                        Forms\Components\TextInput::make('icon')
                            ->label('Ícone (FontAwesome class)')
                            ->required()
                            ->maxLength(255)
                            ->default('fas fa-code'),
                        Forms\Components\TextInput::make('url')
                            ->label('URL do Projeto')
                            ->url()
                            ->maxLength(255),
                        Forms\Components\Select::make('status')
                            ->label('Status')
                            ->options([
                                'active' => 'Ativo',
                                'tools' => 'Ferramentas',
                                'development' => 'Em Desenvolvimento',
                                'inactive' => 'Inativo',
                            ])
                            ->required()
                            ->default('active'),
                        Forms\Components\TextInput::make('status_label')
                            ->label('Rótulo do Status (ex: Sistema Ativo)')
                            ->required()
                            ->maxLength(255)
                            ->default('Sistema Ativo'),
                    ])->columns(2),
                Forms\Components\Section::make('Configurações de Exibição')
                    ->schema([
                        Forms\Components\TextInput::make('sort_order')
                            ->label('Ordem de Exibição')
                            ->required()
                            ->numeric()
                            ->default(0),
                        Forms\Components\Toggle::make('is_visible')
                            ->label('Visível no Portfólio')
                            ->required()
                            ->default(true),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Título')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('status_label')
                    ->label('Status')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'Sistema Ativo' => 'success',
                        'Em Desenvolvimento' => 'warning',
                        default => 'gray',
                    })
                    ->searchable(),
                Tables\Columns\TextColumn::make('sort_order')
                    ->label('Ordem')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\IconColumn::make('is_visible')
                    ->label('Visível')
                    ->boolean(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Criado em')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('sort_order')
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProjects::route('/'),
            'create' => Pages\CreateProject::route('/create'),
            'edit' => Pages\EditProject::route('/{record}/edit'),
        ];
    }
}
