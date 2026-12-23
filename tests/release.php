<?php
declare(strict_types=1);

// The first release heading identifies the version under test, even with older folders present.
$history = file_get_contents(dirname(__DIR__) . '/CHANGELOG.md');
if (!preg_match('/^## (\d+\.\d+\.\d+) - /m', $history, $release)) {
    throw new RuntimeException('Missing release heading');
}
return $release[1];
