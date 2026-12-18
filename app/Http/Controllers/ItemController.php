<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    private function rules(): array
    {
        return [
            'name'  => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'sometimes|integer|min:0',
        ];
    }

    public function index()
    {
        return response()->json(['data' => Item::all()], 200);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());
        $item = Item::create($data);
        return response()->json(['data' => $item], 201);
    }

    public function show(string $id)
    {
        $item = Item::findOrFail($id);
        return response()->json(['data' => $item], 200);
    }

    public function update(Request $request, string $id)
    {
        $item = Item::findOrFail($id);
        $data = $request->validate($this->rules());
        $item->update($data);
        return response()->json(['data' => $item], 200);
    }

    public function destroy(string $id)
    {
        $item = Item::findOrFail($id);
        $item->delete();
        return response()->json(['message' => 'Item deleted'], 200);
    }
}