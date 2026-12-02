<?php

namespace App\Filament\Desk\SharedFileResource\Pages;

use App\Filament\Desk\SharedFileResource;
use Filament\Resources\Pages\EditRecord as BasePage;

class EditRecord extends BasePage
{
    protected static string $resource = SharedFileResource::class;
}
