<?php

declare(strict_types=1);

return [
    'HEADING_TITLE' => 'Orders Exporter',
    'TEXT_ORDERS_EXPORTER_INTRO' => 'Exports are streamed in small database batches so large catalogs do not need to fit in PHP memory.',
    'TEXT_EXPORT_FULL' => 'All orders, full export',
    'TEXT_EXPORT_FULL_OPEN' => 'All orders except Delivered, full export',
    'TEXT_EXPORT_NO_ATTRIBUTES' => 'Products except Delivered, without attributes',
    'TEXT_EXPORT_ATTRIBUTES_ONLY' => 'Products except Delivered, attributes only',
    'BUTTON_DOWNLOAD_EXPORT' => 'Download export',
    'ERROR_INVALID_EXPORT' => 'The requested export type is invalid.',
    'TEXT_VERSION' => 'Version ' . substr(basename(dirname(__DIR__, 4)), 1),
];
