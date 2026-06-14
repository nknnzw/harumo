<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Product;
use Illuminate\Http\Request;
use Idev\EasyAdmin\app\Http\Controllers\DefaultController;

class TransactionController extends DefaultController
{
    protected $modelClass = Transaction::class;
    protected $title;
    protected $generalUri;
    protected $tableHeaders;
    // protected $actionButtons;
    // protected $arrPermissions;
    protected $importExcelConfig;

    public function __construct()
    {
        $this->title = 'Transaction';
        $this->generalUri = 'transaction';
        // $this->arrPermissions = [];
        $this->actionButtons = ['btn_edit', 'btn_show', 'btn_delete'];

        $this->tableHeaders = [
                ['name' => 'No', 'column' => '#', 'order' => true],
                ['name' => 'Trans Code', 'column' => 'transaction_code', 'order' => true],
                ['name' => 'Product', 'column' => 'product_name', 'order' => true],
                ['name' => 'Qty', 'column' => 'quantity', 'order' => true],
                ['name' => 'Total', 'column' => 'total_price', 'order' => true],
                ['name' => 'Updated at', 'column' => 'updated_at', 'order' => true],
        ];


        $this->importExcelConfig = [ 
            'primaryKeys' => [''],
            'headers' => [ 
            ]
        ];
    }


    protected function fields($mode = "create", $id = '-')
{
    $edit = null;
    if ($id != '-') {
        $edit = $this->modelClass::where('id', $id)->first();
    }

    $products = Product::all();

    $productOptions = [];

foreach ($products as $product) {
    $productOptions[] = [
        'value' => $product->code,
        'text' => $product->name,
    ];
}

    return [
        [
            'type' => 'select',
            'label' => 'Product',
            'name' => 'product_code',
            'options' => $productOptions,
            'value' => $edit->product_code ?? '',
        ],
        [
            'type' => 'number',
            'label' => 'Quantity',
            'name' => 'quantity',
            'value' => $edit->quantity ?? 1,
        ],
    ];
}


    protected function rules($id = null)
{
    return [
        'product_code' => 'required',
        'quantity' => 'required|integer|min:1',
    ];
}

    public function store(Request $request)
{
    $request->validate($this->rules());

    $product = Product::where('code', $request->product_code)->firstOrFail();

    $quantity = (int) $request->quantity;
    $unitPrice = (int) $product->price;

    Transaction::create([
        'transaction_code' => 'T' . date('YmdHis'),
        'product_code' => $product->code,
        'product_name' => $product->name,
        'unit_price' => $unitPrice,
        'quantity' => $quantity,
        'total_price' => $unitPrice * $quantity,
    ]);

    return response()->json([
    'status' => true,
    'type' => 'success',
    'icon' => 'success',
    'title' => 'Success',
    'message' => 'Data Was Created Successfully',
    ], 200);    
   
}
    protected function update(Request $request, $id)
{
    $request->validate($this->rules($id));

    $transaction = Transaction::findOrFail($id);
    $product = Product::where('code', $request->product_code)->firstOrFail();

    $quantity = (int) $request->quantity;
    $unitPrice = (int) $product->price;

    $transaction->update([
        'product_code' => $product->code,
        'product_name' => $product->name,
        'unit_price' => $unitPrice,
        'quantity' => $quantity,
        'total_price' => $unitPrice * $quantity,
    ]);

    return response()->json([
    'status' => true,
    'type' => 'success',
    'icon' => 'success',
    'title' => 'Success',
    'message' => 'Data Was Updated Successfully',
    ], 200);

}

}
