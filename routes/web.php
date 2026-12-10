<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Models\Prenda;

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

// ---------- NIVEL 2: Query Builder ----------
// De nuevo, las rutas fijas van ANTES que /{id}.

Route::get('/nivel2/prendas', function () {
    return response()->json(DB::table('prendas')->get());
});

Route::get('/nivel2/stats', function () {
    return response()->json([
        'count' => DB::table('prendas')->count(),
        'avg'   => DB::table('prendas')->avg('precio'),
        'max'   => DB::table('prendas')->max('precio'),
        'min'   => DB::table('prendas')->min('precio'),
    ]);
});

Route::get('/nivel2/prendas/insertar', function () {
    DB::table('prendas')->insert([
        'nombre'     => 'Camisa de lino',
        'talla'      => 'L',
        'color'      => 'Celeste',
        'precio'     => 32.50,
        'stock'      => 14,
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    return response()->json(['mensaje' => 'Prenda insertada']);
});

Route::get('/nivel2/prendas/filtro/{valor}', function ($valor) {
    return response()->json(
        DB::table('prendas')->where('color', $valor)->get()
    );
});

Route::get('/nivel2/prendas/buscar/{texto}', function ($texto) {
    return response()->json(
        DB::table('prendas')->where('nombre', 'LIKE', "%{$texto}%")->get()
    );
});

Route::get('/nivel2/prendas/actualizar/{id}/{valor}', function ($id, $valor) {
    $n = DB::table('prendas')
        ->where('id', $id)
        ->update(['stock' => $valor, 'updated_at' => now()]);
    return response()->json(['filas_afectadas' => $n]);
});

Route::get('/nivel2/prendas/eliminar/{id}', function ($id) {
    $n = DB::table('prendas')->where('id', $id)->delete();
    return response()->json(['filas_eliminadas' => $n]);
});

Route::get('/nivel2/prendas/{id}', function ($id) {
    $p = DB::table('prendas')->where('id', $id)->first();
    return response()->json($p ?? ['error' => 'No encontrada'], $p ? 200 : 404);
});

// ---------- NIVEL 3: Eloquent ----------

Route::get('/nivel3/prendas', function () {
    return response()->json(Prenda::all());
});

Route::get('/nivel3/prendas/insertar', function () {
    $p = Prenda::create([
        'nombre' => 'Abrigo de lana',
        'talla'  => 'M',
        'color'  => 'Camel',
        'precio' => 79.90,
        'stock'  => 8,
    ]);
    return response()->json($p);
});

Route::get('/nivel3/prendas/filtro/{valor}', function ($valor) {
    return response()->json(Prenda::where('color', $valor)->get());
});

Route::get('/nivel3/prendas/actualizar/{id}', function ($id) {
    $p = Prenda::find($id);
    if (!$p) {
        return response()->json(['error' => 'No encontrada'], 404);
    }
    $p->stock = $p->stock + 5;
    $p->save();
    return response()->json($p);
});

Route::get('/nivel3/prendas/eliminar/{id}', function ($id) {
    $p = Prenda::find($id);
    if (!$p) {
        return response()->json(['error' => 'No encontrada'], 404);
    }
    $p->delete();
    return response()->json(['mensaje' => 'Prenda eliminada']);
});

Route::get('/nivel3/prendas/{id}', function ($id) {
    // find devuelve null si no existe; findOrFail lanza un 404 automático
    $conFind = Prenda::find($id);
    $conFail = Prenda::findOrFail($id);
    return response()->json(['find' => $conFind, 'findOrFail' => $conFail]);
});