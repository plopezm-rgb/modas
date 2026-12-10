# Modas: Acceso a datos en Laravel

Proyecto de tienda de ropa (tabla `prendas`) con los tres niveles de acceso a datos.

## Comparativa de los 3 niveles

| Aspecto | Nivel 1 (SQL directo) | Nivel 2 (Query Builder) | Nivel 3 (Eloquent) |
|---|---|---|---|
| ¿Cuántas líneas necesitas para listar todos? | 1 línea: `DB::select('SELECT * FROM prendas')` | 1 línea: `DB::table('prendas')->get()` | 1 línea: `Prenda::all()` |
| ¿Necesitas escribir SQL? | Sí, todo el SQL a mano | No, se encadenan métodos (`where`, `get`...) | No, y tampoco hace falta indicar la tabla |
| ¿Qué devuelve: arrays u objetos? | Array de objetos `stdClass` | Colección de objetos `stdClass` | Colección de modelos `Prenda` |
| ¿Cuál te parece más legible? | El menos legible: SQL mezclado con PHP | Legible, parecido a leer una frase | El más legible y corto |
| ¿Cuál usarías en un proyecto real? ¿Por qué? | Solo para consultas muy especiales | Para informes o consultas complejas | Eloquent en general: menos código, protege con `$fillable` y permite relaciones entre tablas |