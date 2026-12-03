<?php

namespace App\Filament\Books\BusinessWebRecordResource\Pages;

use App\Filament\Books\BusinessWebRecordResource;
use Filament\Resources\Pages\ListRecords as BasePage;

class ListRecords extends BasePage
{
    protected static string $resource = BusinessWebRecordResource::class;
}
