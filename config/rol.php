<?php

return [
    'administrador'=>[
        'products.view', 
        'products.create',
        'products.update',
        'products.delete',

        'proveedores.view', 
        'proveedores.create',
        'proveedores.update',
        'proveedores.delete',

        'cliente.view', 
        'cliente.create',
        'cliente.update',
        'cliente.delete',

        'tipo_movimiento.view', 
        'tipo_movimiento.create',
        'tipo_movimiento.update',
        'tipo_movimiento.delete',

        'usuario.view', 
        'usuario.create',
        'usuario.update',
        'usuario.delete',

        'rol.view', 
        'rol.create',
        'rol.update',
        'rol.delete',

        'venta.view', 
        'venta.create',
        'venta.update',
        'venta.delete',

        'compra_proveedor.view', 
        'compra_proveedor.create',
        'compra_proveedor.update',
        'compra_proveedor.delete',

        'detalle_venta.view', 
        'detalle_venta.create',
        'detalle_venta.update',
        'detalle_venta.delete',

        'detalle_compra.view', 
        'detalle_compra.create',
        'detalle_compra.update',
        'detalle_compra.delete',

        'movimientos.view', 
        'movimientos.create',
        'movimientos.update',
        'movimientos.delete',
    ],

    'supervisor'=> [
        'products.view',
        'products.create',
        'products.update',

        'proveedores.view', 
        'proveedores.create',
        'proveedores.update',

        'cliente.view', 
        'cliente.create',
        'cliente.update',

        'tipo_movimiento.view', 
        'tipo_movimiento.create',
        'tipo_movimiento.update',
        
        'venta.view', 
        'venta.create',
        'venta.update',

        'compra_proveedor.view', 
        'compra_proveedor.create',
        'compra_proveedor.update',  
        
        'detalle_venta.view', 
        'detalle_venta.create',
        'detalle_venta.update',

        'movimientos.view', 
        'movimientos.create',
        'movimientos.update',

    ],

    'empleado'=> [
        'products.view',

        'proveedores.view', 

        'cliente.view', 
        'cliente.create',

        'venta.view', 
        'venta.create',

        'compra_proveedor.view', 

        'detalle_venta.view', 
    ],
];
