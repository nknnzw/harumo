<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Idev\EasyAdmin\app\Http\Controllers\DefaultController;

class ProductController extends DefaultController
{
    protected $modelClass = Product::class;
    protected $title;
    protected $generalUri;
    protected $tableHeaders;
    protected $importExcelConfig;
    // protected $actionButtons;
    // protected $arrPermissions;

    public function __construct()
    {
        $this->title = 'Product';
        $this->generalUri = 'product';
        // $this->arrPermissions = [];
        $this->actionButtons = ['btn_edit', 'btn_show', 'btn_delete'];

        $this->tableHeaders = [
            ['name' => 'No', 'column' => '#', 'order' => true],
            ['name' => 'Code', 'column' => 'code', 'order' => true],
            ['name' => 'Name', 'column' => 'name', 'order' => true],
            ['name' => 'Description', 'column' => 'description', 'order' => true],
            ['name' => 'Price', 'column' => 'price', 'order' => true],
            ['name' => 'Created at', 'column' => 'created_at', 'order' => true],
            ['name' => 'Updated at', 'column' => 'updated_at', 'order' => true],
        ];

        $this->importExcelConfig = [
            'primaryKeys' => ['code'],
            'headers' => [
                'code' => 'Code',
                'name' => 'Name',
                'description' => 'Description',
                'price' => 'Price',
            ]
        ];
    }

    protected function fields($mode = "create", $id = '-')
    {
        $edit = null;
        if ($id != '-') {
            $edit = $this->modelClass::where('id', $id)->first();
        }

        $fields = [
            [
                'type' => 'text',
                'label' => 'Code',
                'name' => 'code',
                'value' => $edit->code ?? '',
            ],
            [
                'type' => 'text',
                'label' => 'Name',
                'name' => 'name',
                'value' => $edit->name ?? '',
            ],
            [
                'type' => 'textarea',
                'label' => 'Description',
                'name' => 'description',
                'value' => $edit->description ?? '',
            ],
            [
                'type' => 'number',
                'label' => 'Price',
                'name' => 'price',
                'value' => $edit->price ?? 0,
            ],
        ];

        return $fields;
    }

    protected function rules($id = null)
    {
        $rules = [
            'code' => 'required|max:255|unique:sqlsrv_custom.products,code,' . $id,
            'name' => 'required|max:255',
            'description' => 'nullable|max:255',
            'price' => 'required|integer|min:0',
        ];

        return $rules;
    }
}