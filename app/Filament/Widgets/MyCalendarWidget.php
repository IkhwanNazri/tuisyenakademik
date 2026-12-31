<?php

namespace App\Filament\Widgets;

use Guava\Calendar\Widgets\CalendarWidget;
use Illuminate\Support\Collection;

class MyCalendarWidget extends CalendarWidget
{
    protected int | string | array $columnSpan = 'full';
    
    // MESTI ADA NI. Kalau tak, dia tak tahu nak lukis apa.
    protected string $calendarView = 'dayGridMonth';

    protected bool $eventClickEnabled = true;

    public function onEventClick(array $info = [], ?string $action = null): void
    {
        \Illuminate\Support\Facades\Log::info('Event Clicked!', $info);
        parent::onEventClick($info, $action);
    }

    public function getEvents(array $fetchInfo = []): \Illuminate\Support\Collection|array
    {
        return \App\Models\Event::query()
            ->where('start', '>=', $fetchInfo['start'])
            ->where('end', '<=', $fetchInfo['end'])
            ->get()
            ->map(function (\App\Models\Event $event) {
                return \Guava\Calendar\ValueObjects\CalendarEvent::make($event)
                    ->title($event->title)
                    ->start($event->start)
                    ->end($event->end)
                    ->backgroundColor($event->color)
                    ->action('view');
            });
    }

    public function authorize($ability, $arguments = []): bool
    {
        return true;
    }

    public function getOptions(): array
    {
        return [
            'headerToolbar' => [
                'left' => 'prev,next today',
                'center' => 'title',
                'right' => 'dayGridMonth,timeGridWeek,timeGridDay',
            ],
            'selectable' => true,
            'editable' => true,
        ];
    }

    public function getSchema(?string $model = null): array
    {
        return [
            \Filament\Forms\Components\TextInput::make('title')
                ->label('Tajuk Event')
                ->readonly(),
            \Filament\Forms\Components\DateTimePicker::make('start')
                ->label('Tarikh & Masa Mula')
                ->readonly(),
            \Filament\Forms\Components\DateTimePicker::make('end')
                ->label('Tarikh & Masa Tamat')
                ->readonly(),
            \Filament\Forms\Components\Textarea::make('description')
                ->label('Keterangan')
                ->readonly(),
        ];
    }

    public function viewAction(): \Filament\Actions\Action
    {
        return \Guava\Calendar\Actions\ViewAction::make();
    }
}