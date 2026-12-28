<?php

declare(strict_types=1);

namespace Team64j\LaravelManagerApi\Layouts;

use Team64j\LaravelManagerApi\Models\Category;
use Team64j\LaravelManagerApi\Models\DocumentgroupName;
use Team64j\LaravelManagerApi\Models\SiteModule;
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

class ModuleLayout extends Layout
{
    public function icon(): string
    {
        return 'fa fa-cube';
    }

    public function iconList(): string
    {
        return 'fa fa-cubes';
    }

    public function title(?string $value = null): string
    {
        return $value ?? __('global.new_module');
    }

    public function titleList(): string
    {
        return __('global.modules');
    }

    public function default(?SiteModule $model = null): array
    {
        $category = $model->category()->firstOr(fn() => new Category());

        $breadcrumbs = [
            [
                'id'    => (int) $category->getKey(),
                'title' => __('global.modules') . ': ' . ($category->category ?? __('global.no_category')),
                'to'    => api_url('elements.modules', ['groupBy' => 'none', 'category' => (int) $category->getKey()]),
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
                        'path'  => '/elements/modules',
                        'close' => true,
                    ]
                )*/
                ->when(
                    $model->getKey(),
                    fn(Actions $actions) => $actions->setDelete(class: 'btn-red')->setCopy()
                )
                ->setSaveAnd(),

            Title::make('data.name')
                ->setTitle($this->title())
                ->setIcon($this->icon())
                ->setId($model->getKey()),

            Tabs::make()
                ->setId('module')
                ->addTab(
                    'general',
                    __('global.page_data_general'),
                    slot: Section::make()
                        ->setSlot([
                            Grid::make()
                                ->setGap('1.25rem')
                                ->addArea([
                                    Input::make('data.name')
                                        ->setLabel(__('global.module_name'))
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
                                        ->setNew()
                                        ->setData([
                                            [
                                                'key'      => $model->category,
                                                'value'    => $model->categories
                                                    ? $model->categories->category
                                                    : __(
                                                        'global.no_category'
                                                    ),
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
                                    CodeEditor::make('data.modulecode')
                                        ->setLabel(__('global.module_code'))
                                        ->setRows(25)
                                        ->setLanguage('php'),
                                ], ['sm' => '3', 'xl' => '2 / 1 / 2 / 4']),
                        ]),
                )
                ->addTab(
                    'settings',
                    __('global.settings_properties'),
                    slot: Section::make()
                        ->setSlot([
                            Input::make('data.guid')
                                ->setLabel('GUID')
                                ->setHelp(__('global.import_params_msg')),

                            Checkbox::make('data.enable_sharedparams')
                                ->setLabel(__('global.enable_sharedparams'))
                                ->setHelp(__('global.enable_sharedparams_msg')),

                            CodeEditor::make('data.properties')
                                ->setRows(25)
                                ->setLanguage('json'),
                        ])
                )
                ->when(
                    config('global.use_udperms'),
                    fn(Tabs $tabs) => $tabs
                        ->addTab(
                            'permissions',
                            __('global.access_permissions'),
                            slot: Section::make()
                                ->setSlot([
                                    __('global.access_permissions_docs_message') . '<br/><br/>',

                                    Checkbox::make('data.is_module_group')
                                        ->setLabel(__('global.all_doc_groups'))
                                        ->setCheckedValue(true, false)
                                        ->setRelation('data.document_groups', [], [], true),

                                    Checkbox::make('data.module_groups')
                                        ->setLabel(__('global.access_permissions_resource_groups'))
                                        ->setData(
                                            DocumentgroupName::all()
                                                ->map(fn(DocumentgroupName $group) => [
                                                    'key'   => $group->getKey(),
                                                    'value' => $group->name,
                                                ])
                                                ->toArray()
                                        )
                                        ->setRelation('data.is_module_group', false, true),
                                ])
                        )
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
                ->setNew(
                    $this->title(),
                    api_url('modules.show', [0]),
                    'btn-green',
                    'fa fa-plus'
                ),

            Title::make()
                ->setTitle($this->titleList())
                ->setIcon($this->iconList())
                ->setHelp(__('global.module_management_msg')),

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
                    'modules',
                    Section::make()
                        ->setSlot([
                            Panel::make('data')
                                ->setId('modules')
                                ->setRoute(api_url('modules.show', [':id']))
                                ->setHistory(true)
                                ->addColumn(
                                    ['#', 'locked'],
                                    null,
                                    ['width' => '3rem'],
                                    false,
                                    [
                                        '<i class="fa fa-cube fa-fw"/>',
                                        '<i class="fa fa-cube fa-fw" title="'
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
                                    __('global.module_name'),
                                    ['width' => '20rem', 'fontWeight' => 500],
                                    true,
                                    filter: true
                                )
                                ->addColumn(
                                    'description',
                                    __('global.module_desc')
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

    public function tree(): array
    {
        return Tab::make()
            ->setId('modules')
            ->setTitle(__('global.modules'))
            ->setIcon($this->iconList())
            ->setPermissions('edit_module')
            ->setRoute(api_url('modules.show', [':id']))
            ->isNeedUpdate()
            ->setSlot(
                Tree::make()
                    ->setId('modules')
                    ->setRoute(api_url('modules.show', [':id']))
                    ->setUrl(api_url('modules.tree'))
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
                                'title' => __('global.new_module'),
                                'to'    => [
                                    'path' => api_url('modules.show', [0]),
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
