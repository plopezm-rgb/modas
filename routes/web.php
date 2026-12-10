<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

Route::get('/', function () {
    return view('welcome');
});

// ---------- NIVEL 1: SQL directo ----------
// Las rutas fijas (stats, insertar...) van ANTES que /{id}, si no Laravel las confunde con un id.

Route::get('/nivel1/prendas', function () {
    return response()->json(DB::select('SELECT * FROM prendas'));
});

Route::get('/nivel1/prendas/stats', function () {
    $r = DB::select('SELECT COUNT(*) AS total, AVG(precio) AS media_precio FROM prendas');
    return response()->json($r[0]);
});

Route::get('/nivel1/prendas/insertar', function () {
    DB::insert(
        'INSERT INTO prendas (nombre, talla, color, precio, stock, created_at, updated_at) VALUES (?, ?, ?, ?, ?, NOW(), NOW())',
        ['Falda plisada', 'S', 'Gris', 24.90, 12]
    );
    return response()->json(['mensaje' => 'Prenda insertada']);
});

Route::get('/nivel1/prendas/baratos/{precio}', function ($precio) {
    return response()->json(
        DB::select('SELECT * FROM prendas WHERE precio <= ? ORDER BY precio ASC', [$precio])
    );
});

Route::get('/nivel1/prendas/filtro/{valor}', function ($valor) {
    return response()->json(
        DB::select('SELECT * FROM prendas WHERE color = ?', [$valor])
    );
});

Route::get('/nivel1/prendas/actualizar/{id}/{valor}', function ($id, $valor) {
    $n = DB::update('UPDATE prendas SET stock = ?, updated_at = NOW() WHERE id = ?', [$valor, $id]);
    return response()->json(['filas_afectadas' => $n]);
});

Route::get('/nivel1/prendas/eliminar/{id}', function ($id) {
    $n = DB::delete('DELETE FROM prendas WHERE id = ?', [$id]);
    return response()->json(['filas_eliminadas' => $n]);
});

Route::get('/nivel1/prendas/{id}', function ($id) {
    $r = DB::select('SELECT * FROM prendas WHERE id = ?', [$id]);
    return response()->json($r[0] ?? ['error' => 'No encontrada'], $r ? 200 : 404);
});