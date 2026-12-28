<?php

declare(strict_types=1);

namespace Team64j\LaravelManagerApi\Layouts;

use Team64j\LaravelManagerApi\Models\Category;
use Team64j\LaravelManagerComponents\Actions;
use Team64j\LaravelManagerComponents\GlobalTab;
use Team64j\LaravelManagerComponents\Input;
use Team64j\LaravelManagerComponents\Number;
use Team64j\LaravelManagerComponents\Panel;
use Team64j\LaravelManagerComponents\Section;
use Team64j\LaravelManagerComponents\Tab;
use Team64j\LaravelManagerComponents\Tabs;
use Team64j\LaravelManagerComponents\Title;
use Team64j\LaravelManagerComponents\Tree;

class CategoryLayout extends Layout
{
    public function icon(): string
    {
        return 'fa fa-object-group';
    }

    public function iconList(): string
    {
        return 'fa fa-object-group';
    }

    public function iconSort(): string
    {
        return 'fa fa-sort-numeric-asc';
    }

    public function title(): string
    {
        return __('global.new_category');
    }

    public function titleList(): string
    {
        return __('global.category_management');
    }

    public function titleSort(): string
    {
        return __('global.cm_sort_categories');
    }

    public function default(?Category $model = null): array
    {
        return [
            GlobalTab::make()
                ->setTitle($model->category ?? $this->title())
                ->setIcon($this->icon()),

            Actions::make()
                /*->setCancel(
                    __('global.cancel'),
                    [
                        'path'  => '/elements/categories',
                        'close' => true,
                    ]
                )*/
                ->when(
                    $model->getKey(),
                    fn(Actions $actions) => $actions->setDelete(class: 'btn-red')->setCopy()
                )
                ->setSaveAnd(),

            Title::make('data.category')
                ->setTitle(__('global.new_category'))
                ->setIcon($this->icon())
                ->setId($model->getKey()),

            Tabs::make()
                ->setId('category')
                ->addTab(
                    'general',
                    icon: $this->icon(),
                    slot: Section::make()
                        ->setSlot([
                            Input::make('data.category')
                                ->setLabel(__('global.cm_category_name'))
                                ->isRequired()
                                ->setAttribute('style', ['margin-bottom' => '1rem']),

                            Number::make('data.rank')
                                ->setLabel(__('global.cm_category_position')),
                        ])
                ),
        ];
    }

    public function list(): array
    {
        return [
            GlobalTab::make()
                ->setTitle($this->titleList())
                ->setIcon($this->iconList()),

            Actions::make()
                ->setAction('sort', $this->titleSort(), api_url('categories.sort'), null, 'fa fa-sort')
                ->setNew(
                    __('global.cm_add_new_category'),
                    api_url('categories.show', [0]),
                    'btn-green',
                    'fa fa-plus'
                ),

            Title::make()
                ->setTitle($this->titleList())
                ->setIcon($this->iconList()),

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
                    'categories',
                    Section::make()
                        ->setSlot([
                            Panel::make('data')
                                ->setId('categories')
                                ->setRoute(api_url('categories.show', [':id']))
                                ->setHistory(true)
                                ->addColumn(
                                    '#',
                                    null,
                                    ['width' => '3rem'],
                                    false,
                                    [],
                                    [
                                        [
                                            'icon'      => 'fa fa-object-group fa-fw pointer-events-none',
                                            'noOpacity' => true,
                                        ],
                                    ]
                                )
                                ->addColumn(
                                    'id',
                                    __('global.id'),
                                    ['width' => '5rem', 'textAlign' => 'right', 'fontWeight' => 'bold'],
                                    true
                                )
                                ->addColumn(
                                    'category',
                                    __('global.cm_category_name'),
                                    ['fontWeight' => 500],
                                    true,
                                    filter: true
                                )
                                ->addColumn(
                                    'rank',
                                    __('global.cm_category_position'),
                                    ['width' => '15rem', 'textAlign' => 'center'],
                                    true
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
                    'path'  => api_url('elements.categories'),
                    'close' => true,
                ])
                ->setSave(),

            Title::make()
                ->setTitle($this->titleSort())
                ->setIcon('fa fa-sort-numeric-asc'),

            Panel::make('data')
                ->setId('categories')
                ->isDraggable('priority')
                ->addColumn(
                    '#',
                    '#',
                    ['width' => '5rem', 'textAlign' => 'center'],
                    false,
                    [],
                    [],
                    false,
                    'fa fa-bars fa-fw'
                )
                ->addColumn(
                    'id',
                    __('global.id'),
                    ['width' => '5rem', 'textAlign' => 'right', 'fontWeight' => 'bold']
                )
                ->addColumn('category', __('global.cm_category_name'), ['fontWeight' => 500])
                ->addColumn(
                    'rank',
                    __('global.cm_category_position'),
                    ['width' => '15rem', 'textAlign' => 'center']
                )
                ->isDraggable('rank'),
        ];
    }

    public function tree(): array
    {
        return Tab::make()
            ->setId('categories')
            ->setIcon($this->iconList())
            ->setTitle($this->titleList())
            ->setPermissions(['category_manager'])
            ->setRoute(api_url('categories.show', [':id']))
            ->isNeedUpdate()
            ->setSlot(
                Tree::make()
                    ->setId('categories')
                    ->setRoute(api_url('categories.show', [':id']))
                    ->setUrl(api_url('categories.tree'))
                    ->isCategory()
                    ->setAppends(['id'])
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
                                'title' => __('global.new_category'),
                                'to'    => [
                                    'path' => api_url('categories.show', [0]),
                                ],
                            ],
                        ],
                    ])
                    ->setSettings([
                        'order' => 'category',
                    ])
            )
            ->toArray();
    }
}
