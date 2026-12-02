<?php

namespace App\Filament\Desk\SharedFileResource\Pages;

use App\Filament\Desk\SharedFileResource;
use Filament\Resources\Pages\ListRecords as BasePage;

class ListRecords extends BasePage
{
    protected static string $resource = SharedFileResource::class;
}
