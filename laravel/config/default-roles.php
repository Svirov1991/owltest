<?php
return [
    [
        "name" => "administrator",
        "label" => "Адміністратор",
        "permissions" => [
            "user.viewAny",
            "user.viewYourOwn",
            "user.create",
            "user.update",
            "user.delete",

            // company
            "company.viewAny",
            "company.view",

            // role
            "role.viewAny",
            "role.create",
            "role.update",
            "role.delete",

            // division
            "division.viewAny",
            "division.create",
            "division.update",
            "division.delete",

            // warehouse
            "warehouse.viewAny",
            "warehouse.viewYourOwn",
            "warehouse.view",
            "warehouse.create",
            "warehouse.update",
            "warehouse.delete",
            "warehouse.restore",
            "warehouse.forceDelete",

            // zones
            "zone.viewAny",
            "zone.viewYourOwn",
            "zone.view",
            "zone.create",
            "zone.update",
            "zone.delete",
            "zone.restore",
            "zone.forceDelete",

            // sectors
            "sector.viewAny",
            "sector.viewYourOwn",
            "sector.view",
            "sector.create",
            "sector.update",
            "sector.delete",
            "sector.restore",
            "sector.forceDelete",

            // racks
            "rack.viewAny",
            "rack.viewYourOwn",
            "rack.view",
            "rack.create",
            "rack.update",
            "rack.delete",
            "rack.restore",
            "rack.forceDelete",

            // levels
            "level.viewAny",
            "level.viewYourOwn",
            "level.view",
            "level.create",
            "level.update",
            "level.delete",
            "level.restore",
            "level.forceDelete",

            // cells
            "cell.viewAny",
            "cell.viewYourOwn",
            "cell.view",
            "cell.create",
            "cell.update",
            "cell.delete",
            "cell.restore",
            "cell.forceDelete",

            // cellContents
            "cellContent.viewAny",
            "cellContent.viewYourOwn",
            "cellContent.view",
            "cellContent.create",
            "cellContent.update",
            "cellContent.delete",
            "cellContent.restore",
            "cellContent.forceDelete",
        ]
    ],
    [
        "name" => "menedzer-skladu",
        "label" => "Менеджер складу",
        "permissions" => [
            'user.viewYourOwn',
            'user.create',
            'user.delete',

            'company.viewAny',
            'company.view',

            'division.viewAny',

            'warehouse.viewYourOwn',
            'warehouse.view',
            'warehouse.update',

            'zone.viewYourOwn',
            'zone.view',
            'zone.create',
            'zone.update',
            'zone.delete',
            'zone.restore',
            'zone.forceDelete',

            'sector.viewYourOwn',
            'sector.view',
            'sector.create',
            'sector.update',
            'sector.delete',
            'sector.restore',
            'sector.forceDelete',

            'rack.viewYourOwn',
            'rack.view',
            'rack.create',
            'rack.update',
            'rack.delete',
            'rack.restore',
            'rack.forceDelete',

            'level.viewYourOwn',
            'level.view',
            'level.create',
            'level.update',
            'level.delete',
            'level.restore',
            'level.forceDelete',

            'cell.viewYourOwn',
            'cell.view',
            'cell.create',
            'cell.update',
            'cell.delete',
            'cell.restore',
            'cell.forceDelete',

            'cellContent.viewYourOwn',
            'cellContent.view',
            'cellContent.create',
            'cellContent.update',
            'cellContent.delete',
            'cellContent.restore',
            'cellContent.forceDelete',
        ]
    ],
    [
        "name" => "kladovshhik",
        "label" => "Кладовщик",
        "permissions" => [
            'company.viewAny',
            'company.view',

            'division.viewAny',

            'warehouse.viewYourOwn',
            'warehouse.view',

            'zone.viewYourOwn',
            'zone.view',

            'sector.viewYourOwn',
            'sector.view',

            'rack.viewYourOwn',
            'rack.view',

            'level.viewYourOwn',
            'level.view',

            'cell.viewYourOwn',
            'cell.view',

            'cellContent.viewYourOwn',
            'cellContent.view',
            'cellContent.create',
            'cellContent.update',
            'cellContent.delete',
            'cellContent.restore',
            'cellContent.forceDelete',
        ]
    ],
    [
        "name" => "operator",
        "label" => "Оператор",
        "permissions" => [
            'company.viewAny',
            'company.view',

            'division.viewAny',

            'warehouse.viewYourOwn',
            'warehouse.view',

            'zone.viewYourOwn',
            'zone.view',

            'sector.viewYourOwn',
            'sector.view',

            'rack.viewYourOwn',
            'rack.view',

            'level.viewYourOwn',
            'level.view',

            'cell.viewYourOwn',
            'cell.view',

            'cellContent.viewYourOwn',
            'cellContent.view',
        ]
    ]
];
