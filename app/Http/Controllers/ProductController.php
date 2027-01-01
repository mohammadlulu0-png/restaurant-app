<?php

namespace App\Http\Controllers;

class ProductController extends Controller
{
    private function products(): array
    {
        return [
            ['id' => 1, 'name' => 'برجر لحم', 'price' => 35, 'category' => 'وجبات', 'description' => 'برجر لحم مع جبنة وخضار.'],
            ['id' => 2, 'name' => 'بيتزا خضار', 'price' => 45, 'category' => 'بيتزا', 'description' => 'بيتزا بالخضار الطازجة.'],
            ['id' => 3, 'name' => 'مشاوي مشكلة', 'price' => 90, 'category' => 'وجبات', 'description' => 'كباب وشيش طاووق مع الخبز.'],
            ['id' => 4, 'name' => 'سلطة سيزر', 'price' => 25, 'category' => 'سلطات', 'description' => 'خس ودجاج وصوص السيزر.'],
            ['id' => 5, 'name' => 'منسف', 'price' => 70, 'category' => 'وجبات', 'description' => 'منسف باللحم واللبن الجميد.'],
        ];
    }

    public function index()
    {
        $products = $this->products();

        return view('products.index', compact('products'));
    }

    public function show(string $id)
    {
        $product = collect($this->products())->firstWhere('id', (int) $id);

        if (! $product) {
            abort(404);
        }

        return view('products.show', compact('product'));
    }
        public function category(string $name)
    {
        $categories = ['meals' => 'وجبات', 'pizza' => 'بيتزا', 'salads' => 'سلطات'];
        $category = $categories[$name];

        $products = collect($this->products())->where('category', $category);

        return view('products.index', compact('products', 'category'));
    }
}