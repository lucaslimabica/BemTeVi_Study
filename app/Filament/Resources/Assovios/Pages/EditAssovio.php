<?php

namespace App\Filament\Resources\Assovios\Pages;

use App\Filament\Resources\Assovios\AssovioResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditAssovio extends EditRecord
{
    protected static string $resource = AssovioResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
