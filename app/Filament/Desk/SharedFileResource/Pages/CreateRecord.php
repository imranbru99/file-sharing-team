<?php

namespace App\Filament\Desk\SharedFileResource\Pages;

use App\Filament\Desk\SharedFileResource;
use Filament\Resources\Pages\CreateRecord as BasePage;

class CreateRecord extends BasePage
{
    protected static string $resource = SharedFileResource::class;
}
