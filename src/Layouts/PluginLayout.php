<?php

declare(strict_types=1);

namespace Team64j\LaravelManagerApi\Layouts;

use Team64j\LaravelManagerApi\Models\Category;
use Team64j\LaravelManagerApi\Models\SitePlugin;
use Team64j\LaravelManagerComponents\Actions;
use Team64j\LaravelManagerComponents\Checkbox;
use Team64j\LaravelManagerComponents\CodeEditor;
use Team64j\LaravelManagerComponents\Crumbs;
use Team64j\LaravelManagerComponents\GlobalTab;
use Team64j\LaravelManagerComponents\Grid;
use Team64j\LaravelManagerComponents\Input;
use Team64j\LaravelManagerComponents\Panel;
use Team64j\LaravelManagerComponents\Section;
use Team64j\LaravelManagerComponents\Select;
use Team64j\LaravelManagerComponents\Tab;
use Team64j\LaravelManagerComponents\Tabs;
use Team64j\LaravelManagerComponents\Textarea;
use Team64j\LaravelManagerComponents\Title;
use Team64j\LaravelManagerComponents\Tree;

class PluginLayout extends Layout
{
    public function title(?string $value = null): string
    {
        return $value ?? __('global.new_plugin');
    }

    public function titleList(): string
    {
        return __('global.plugins');
    }

    public function icon(): string
    {
        return 'fa fa-plug';
    }

    public function iconList(): string
    {
        return 'fa fa-plug';
    }

    public function iconSort(): string
    {
        return 'fa fa-sort-numeric-asc';
    }

    public function titleSort(): string
    {
        return __('global.plugin_priority_title');
    }

    public function default(?SitePlugin $model = null): array
    {
        $category = $model->categories()->firstOr(fn() => new Category());

        $breadcrumbs = [
            [
                'id'    => (int) $category->getKey(),
                'title' => $this->titleList() . ': ' . ($category->category ?? __('global.no_category')),
                'to'    => api_url('elements.plugins', ['groupBy' => 'none', 'category' => (int) $category->getKey()]),
            ],
        ];

        return [
            GlobalTab::make()
                ->setTitle($model->name ?? $this->title())
                ->setIcon($this->icon()),

            Actions::make()
                /*->setCancel(
                    __('global.cancel'),
                    [
                        'path'  => '/elements/plugins',
                        'close' => true,
                    ]
                )*/
                ->when(
                    $model->getKey(),
                    fn(Actions $actions) => $actions->setDelete(class: 'btn-red')->setCopy()
                )
                ->setSaveAnd(),

            Title::make('name')
                ->setTitle($this->title())
                ->setIcon($this->icon())
                ->setId($model->getKey()),

            Tabs::make()
                ->setId('plugin')
                ->addTab(
                    'general',
                    __('global.page_data_general'),
                    slot: Section::make()
                        ->setSlot([
                            Grid::make()
                                ->setGap('1.25rem')
                                ->addArea([
                                    Input::make('data.name')
                                        ->setLabel(__('global.tmplvars_name'))
                                        ->isRequired()
                                        ->setAttribute('style', ['margin-bottom' => '1rem']),

                                    Textarea::make('data.description')
                                        ->setLabel(__('global.tmplvars_description'))
                                        ->setRows(2)
                                        ->setAttribute('style', ['margin-bottom' => '1rem']),

                                    Checkbox::make('data.analyze')
                                        ->setLabel(__('global.parse_docblock'))
                                        ->setHelp(__('global.parse_docblock_msg'))
                                        ->setCheckedValue(1, 0),
                                ], ['sm' => '1', 'xl' => '1 / 1 / 1 / 3'])
                                ->addArea([
                                    Select::make('data.category')
                                        ->setLabel(__('global.existing_category'))
                                        ->setUrl(api_url('categories.select'))
                                        ->setData([
                                            [
                                                'key'      => $model->category,
                                                'value'    => $model->category
                                                    ? $model->categories->category
                                                    : __('global.no_category'),
                                                'selected' => true,
                                            ],
                                        ])
                                        ->setAttribute('style', ['margin-bottom' => '1rem']),

                                    Checkbox::make('data.disabled')
                                        ->setLabel(__('global.disabled'))
                                        ->setCheckedValue(1, 0)
                                        ->setAttribute('style', ['margin-bottom' => '1rem']),

                                    Checkbox::make('data.locked')
                                        ->setLabel(__('global.lock_tmplvars_msg'))
                                        ->setCheckedValue(1, 0),
                                ], ['sm' => '2', 'xl' => '1 / 3 / 1 / 3'])
                                ->addArea([
                                    CodeEditor::make('data.plugincode')
                                        ->setLabel(__('global.plugin_code'))
                                        ->setRows(25)
                                        ->setLanguage('php'),
                                ], ['sm' => '3', 'xl' => '2 / 1 / 2 / 4']),
                        ]),
                )
                ->addTab(
                    'events',
                    __('global.settings_events'),
                    slot: Section::make()
                        ->setSlot([
                            Panel::make('data')
                                ->setSlotTop('<div class="p-5 w-full">' . __('global.plugin_event_msg') . '</div>')
                                ->setUrl(api_url('plugins.events'))
                                ->addColumn(
                                    'checked',
                                    style: ['width' => '1%'],
                                    selectable: true,
                                    component: Checkbox::make('events')->setKeyValue('id')
                                )
                                ->addColumn(
                                    'name'
                                ),
                        ])
                )
                ->addTab(
                    'settings',
                    __('global.settings_properties'),
                    slot: Section::make()
                        ->setSlot([
                            CodeEditor::make('data.properties')
                                ->setLanguage('json')
                                ->setRows('full')
                                ->isFullSize(),
                        ])
                ),

            Crumbs::make()->setData($breadcrumbs),
        ];
    }

    public function list(): array
    {
        return [
            GlobalTab::make()
                ->setTitle($this->titleList())
                ->setIcon($this->iconList()),

            Actions::make()
                ->setAction('sort', __('global.plugin_priority'), api_url('plugins.sort'), null, 'fa fa-sort')
                ->setNew(
                    $this->title(),
                    api_url('plugins.show', [0]),
                    'btn-green',
                    'fa fa-plus'
                ),

            Title::make()
                ->setTitle($this->titleList())
                ->setIcon($this->icon())
                ->setHelp(__('global.plugin_management_msg')),

            Tabs::make()
                ->setId('elements')
                ->setHistory(true)
                ->isWatch()
                ->addTab(
                    'templates',
                    __('global.templates'),
                    'fa fa-newspaper',
                    '',
                    ['edit_template'],
                    api_url('elements.templates'),
                )
                ->addTab(
                    'tvs',
                    __('global.tmplvars'),
                    'fa fa-list-alt',
                    '',
                    ['edit_template', 'edit_snippet', 'edit_chunk', 'edit_plugin'],
                    api_url('elements.tvs')
                )
                ->addTab(
                    'chunks',
                    __('global.htmlsnippets'),
                    'fa fa-th-large',
                    '',
                    ['edit_chunk'],
                    api_url('elements.chunks')
                )
                ->addTab(
                    'snippets',
                    __('global.snippets'),
                    'fa fa-code',
                    '',
                    ['edit_snippet'],
                    api_url('elements.snippets')
                )
                ->addTab(
                    'plugins',
                    __('global.plugins'),
                    'fa fa-plug',
                    '',
                    ['edit_plugin'],
                    api_url('elements.plugins')
                )
                ->addTab(
                    'modules',
                    __('global.modules'),
                    'fa fa-cubes',
                    '',
                    ['edit_module'],
                    api_url('elements.modules')
                )
                ->addTab(
                    'categories',
                    __('global.category_management'),
                    'fa fa-object-group',
                    '',
                    ['category_manager'],
                    api_url('elements.categories')
                )
                ->addSlot(
                    'plugins',
                    Section::make()
                        ->setSlot([
                            Panel::make('data')
                                ->setId('plugins')
                                ->setRoute(api_url('plugins.show', [':id']))
                                ->setHistory(true)
                                ->addColumn(
                                    ['#', 'locked'],
                                    null,
                                    ['width' => '3rem'],
                                    false,
                                    [
                                        '<i class="fa fa-plug fa-fw"/>',
                                        '<i class="fa fa-plug fa-fw" data-tooltip="'
                                        . __('global.locked') . '"><i class="fa fa-lock"/></i>',
                                    ]
                                )
                                ->addColumn(
                                    'id',
                                    __('global.id'),
                                    ['width' => '5rem', 'textAlign' => 'right', 'fontWeight' => 'bold'],
                                    true
                                )
                                ->addColumn(
                                    'name',
                                    __('global.plugin_name'),
                                    ['width' => '20rem', 'fontWeight' => 500],
                                    true,
                                    filter: true
                                )
                                ->addColumn(
                                    'description',
                                    __('global.plugin_desc')
                                )
                                ->addColumn(
                                    'disabled',
                                    __('global.disabled'),
                                    ['width' => '10rem', 'textAlign' => 'center'],
                                    true,
                                    [
                                        0 => '<span class="text-success">' . __('global.no') . '</span>',
                                        1 => '<span class="text-error">' . __('global.yes') . '</span>',
                                    ]
                                ),
                        ])
                ),
        ];
    }

    public function sort(): array
    {
        return [
            GlobalTab::make()
                ->setTitle($this->titleSort())
                ->setIcon($this->iconSort()),

            Actions::make()
                ->setCancelTo([
                    'path'  => api_url('elements.plugins'),
                    'close' => true,
                ])
                ->setSave(),

            Title::make()
                ->setTitle($this->titleSort())
                ->setIcon($this->iconSort()),

            Section::make()
                ->setSlot([
                    Panel::make('data')
                        ->setId('plugins')
                        ->isDraggable('priority')
                        ->addColumn(
                            '#',
                            '#',
                            ['width' => '5rem', 'textAlign' => 'center'],
                            icon: 'fa fa-bars fa-fw'
                        )
                        ->addColumn(
                            'id',
                            __('global.id'),
                            ['width' => '5rem', 'textAlign' => 'right', 'fontWeight' => 'bold']
                        )
                        ->addColumn(
                            'name',
                            __('global.plugin_name'),
                            ['fontWeight' => 500]
                        )
                        ->addColumn(
                            'priority',
                            __('global.tmplvars_rank'),
                            ['width' => '15rem', 'textAlign' => 'center']
                        ),
                ]),
        ];
    }

    public function tree(): array
    {
        return Tab::make()
            ->setId('plugins')
            ->setTitle($this->titleList())
            ->setIcon($this->iconList())
            ->setPermissions('edit_plugin')
            ->setRoute(api_url('plugins.show', [':id']))
            ->isNeedUpdate()
            ->setSlot(
                Tree::make()
                    ->setId('plugins')
                    ->setRoute(api_url('plugins.show', [':id']))
                    ->setUrl(api_url('plugins.tree'))
                    ->isCategory()
                    ->setAppends(['id'])
                    ->setAliases([
                        'locked' => 'locked:1',
                        'muted'  => 'disabled:1',
                    ])
                    ->setIcons([
                        'default' => $this->icon(),
                    ])
                    ->setMenu([
                        'actions' => [
                            [
                                'icon'   => 'fa fa-refresh',
                                'click'  => 'update',
                                'loader' => true,
                            ],
                            [
                                'icon'  => 'fa fa-circle-plus',
                                'title' => __('global.new_plugin'),
                                'to'    => [
                                    'path' => api_url('plugins.show', [0]),
                                ],
                            ],
                        ],
                    ])
                    ->setSettings([
                        'parent' => -1,
                    ])
            )
            ->toArray();
    }
}
