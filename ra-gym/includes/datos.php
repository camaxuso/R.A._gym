<?php
// Datos de ejemplo mientras no hay base de datos.

$clientes = [
    ['id' => 1001, 'nombre' => 'Carlos Ramírez',  'tipo' => 'Cliente',  'plan' => 'Mensual',   'vence' => '2026-12-20', 'estado' => 'Activo'],
    ['id' => 1002, 'nombre' => 'Ana López',       'tipo' => 'Cliente',  'plan' => 'Trimestral','vence' => '2027-01-15', 'estado' => 'Activo'],
    ['id' => 1003, 'nombre' => 'Luis Hernández',  'tipo' => 'Cliente',  'plan' => 'Mensual',   'vence' => '2026-11-28', 'estado' => 'Vencido'],
    ['id' => 1004, 'nombre' => 'María Torres',    'tipo' => 'Cliente',  'plan' => 'Anual',     'vence' => '2027-08-02', 'estado' => 'Activo'],
    ['id' => 2001, 'nombre' => 'Roberto Acosta',  'tipo' => 'Empleado', 'plan' => '—',         'vence' => '—',          'estado' => 'Activo'],
    ['id' => 2002, 'nombre' => 'Sofía Mendoza',   'tipo' => 'Empleado', 'plan' => '—',         'vence' => '—',          'estado' => 'Activo'],
];

$maquinas = [
    ['id' => 1,  'nombre' => 'Caminadora 1',      'zona' => 'Cardio',  'estado' => 'Operativa'],
    ['id' => 2,  'nombre' => 'Caminadora 2',      'zona' => 'Cardio',  'estado' => 'Operativa'],
    ['id' => 3,  'nombre' => 'Caminadora 3',      'zona' => 'Cardio',  'estado' => 'Mantenimiento'],
    ['id' => 5,  'nombre' => 'Press de banca',    'zona' => 'Pesas',   'estado' => 'Operativa'],
    ['id' => 8,  'nombre' => 'Prensa de piernas', 'zona' => 'Pesas',   'estado' => 'Operativa'],
    ['id' => 10, 'nombre' => 'Máquina 10 (Polea)','zona' => 'Pesas',   'estado' => 'Fallando'],
    ['id' => 12, 'nombre' => 'Bicicleta estática','zona' => 'Cardio',  'estado' => 'Operativa'],
];

$productos = [
    ['id' => 1, 'nombre' => 'Agua 600ml',         'categoria' => 'Bebidas',    'stock' => 48, 'minimo' => 20, 'precio' => 15],
    ['id' => 2, 'nombre' => 'Bebida isotónica',   'categoria' => 'Bebidas',    'stock' => 12, 'minimo' => 15, 'precio' => 25],
    ['id' => 3, 'nombre' => 'Proteína whey 2lb',  'categoria' => 'Suplementos','stock' => 6,  'minimo' => 5,  'precio' => 780],
    ['id' => 4, 'nombre' => 'Creatina 300g',      'categoria' => 'Suplementos','stock' => 3,  'minimo' => 5,  'precio' => 420],
    ['id' => 5, 'nombre' => 'Toalla R.A. GYM',    'categoria' => 'Accesorios', 'stock' => 20, 'minimo' => 8,  'precio' => 120],
];

