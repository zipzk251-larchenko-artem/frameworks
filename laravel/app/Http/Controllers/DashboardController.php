<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class DashboardController extends Controller
{
    private string $file = 'app/data.json';

    private function readData()
    {
        if (!File::exists(storage_path($this->file))) {
            return [];
        }

        return json_decode(File::get(storage_path($this->file)), true);
    }

    private function writeData($data)
    {
        File::put(storage_path($this->file), json_encode($data, JSON_PRETTY_PRINT));
    }

    public function index()
    {
        return response()->json($this->readData());
    }

    public function show($id)
    {
        $items = $this->readData();

        foreach ($items as $item) {
            if ($item['id'] == $id) {
                return response()->json($item);
            }
        }

        return response()->json(['message' => 'Not found'], 404);
    }

    public function store(Request $request)
    {
        $items = $this->readData();

        $new = [
            'id' => count($items) + 1,
            'title' => $request->title,
            'type' => $request->type,
            'value' => $request->value,
            'description' => $request->description
        ];

        $items[] = $new;

        $this->writeData($items);

        return response()->json($new, 201);
    }

    public function update(Request $request, $id)
    {
        $items = $this->readData();

        foreach ($items as &$item) {
            if ($item['id'] == $id) {
                $item['title'] = $request->title ?? $item['title'];
                $item['type'] = $request->type ?? $item['type'];
                $item['value'] = $request->value ?? $item['value'];
                $item['description'] = $request->description ?? $item['description'];

                $this->writeData($items);

                return response()->json($item);
            }
        }

        return response()->json(['message' => 'Not found'], 404);
    }

    public function destroy($id)
    {
        $items = $this->readData();

        foreach ($items as $key => $item) {
            if ($item['id'] == $id) {
                unset($items[$key]);

                $this->writeData(array_values($items));

                return response()->json(['message' => 'Deleted']);
            }
        }

        return response()->json(['message' => 'Not found'], 404);
    }
}
