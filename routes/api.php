<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Validator;
use App\Models\WasteType;

// 1. GET semua jenis sampah (Status 200)
Route::get('/waste-types', function () {
    return response()->json(WasteType::all(), 200);
});

// 2. GET detail 1 jenis sampah (Status 200 / 404)
Route::get('/waste-types/{id}', function ($id) {
    $item = WasteType::find($id);
    if (!$item) {
        return response()->json(['error' => 'Data tidak ditemukan'], 404);
    }
    return response()->json($item, 200);
});

// 3. POST tambah jenis sampah baru + validasi (Status 201 / 400)
Route::post('/waste-types', function (Request $request) {
    $validator = Validator::make($request->all(), [
        'kode' => 'required|string|max:50',
        'kategori' => 'required|string|max:100',
        'nama' => 'required|string|max:100',
        'harga' => 'required|numeric|min:1',
        'aktif' => 'boolean',
    ]);

    if ($validator->fails()) {
        return response()->json(['errors' => $validator->errors()], 400);
    }

    $item = WasteType::create($validator->validated());
    return response()->json($item, 201);
});