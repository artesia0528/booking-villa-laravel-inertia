<?php

namespace App\Filament\Resources\Bookings\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class BookingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('code')->label(__('admin.fields.code'))->disabled(),
                Select::make('unit_id')->label(__('admin.fields.unit'))->relationship('unit', 'name')->disabled(),
                TextInput::make('guest_name')->label(__('admin.fields.guest_name'))->disabled(),
                TextInput::make('guest_email')->label(__('admin.fields.guest_email'))->disabled(),
                DatePicker::make('check_in')->label(__('admin.fields.check_in'))->disabled(),
                DatePicker::make('check_out')->label(__('admin.fields.check_out'))->disabled(),
                TextInput::make('nights')->label(__('admin.fields.nights'))->disabled(),
                TextInput::make('guests')->label(__('admin.fields.guests'))->disabled(),
                TextInput::make('quantity')->label(__('admin.fields.quantity'))->disabled(),
                Select::make('source')->label(__('admin.fields.source'))->disabled(),
                Select::make('status')->label(__('admin.fields.status'))->disabled(),
                TextInput::make('subtotal')->label(__('admin.fields.subtotal'))->disabled(),
                TextInput::make('extra_guest_total')->label(__('admin.fields.extra_guest_total'))->disabled(),
                TextInput::make('cleaning_fee')->label(__('admin.fields.cleaning_fee'))->disabled(),
                TextInput::make('addons_total')->label(__('admin.fields.addons_total'))->disabled(),
                TextInput::make('discount')->label(__('admin.fields.discount'))->disabled(),
                TextInput::make('total')->label(__('admin.fields.total'))->disabled(),
                Textarea::make('notes')->label(__('admin.fields.notes'))->disabled()->columnSpanFull(),
            ]);
    }
}
