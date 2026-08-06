<?php

namespace App\Filament\Resources\Assovios\Pages;

use App\Filament\Resources\Assovios\AssovioResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAssovios extends ListRecords
{
    protected static string $resource = AssovioResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
