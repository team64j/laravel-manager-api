<?php

declare(strict_types=1);

namespace Team64j\LaravelManagerApi\Layouts;

use Team64j\LaravelManagerComponents\GlobalTab;
use Team64j\LaravelManagerComponents\Panel;
use Team64j\LaravelManagerComponents\Section;
use Team64j\LaravelManagerComponents\Title;

class SystemInfoLayout extends Layout
{
    public function icon(): string
    {
        return 'fa fa-info';
    }

    public function title(): string
    {
        return __('global.view_sysinfo');
    }

    public function default(): array
    {
        return [
            GlobalTab::make()
                ->setTitle($this->title())
                ->setIcon($this->icon()),

            Title::make()
                ->setTitle($this->title())
                ->setIcon($this->icon()),

            Section::make()
                ->setSlot([
                    Panel::make('data')
                        ->setId('system-info')
                        ->addColumn('name')
                        ->addColumn('value'),
                ]),
        ];
    }
}
