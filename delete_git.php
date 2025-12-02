<?php
function deleteFolder($folder) {
    if (!is_dir($folder)) return;
    $items = scandir($folder);
    foreach ($items as $item) {
        if ($item === '.' || $item === '..') continue;
        $path = $folder . DIRECTORY_SEPARATOR . $item;
        is_dir($path) ? deleteFolder($path) : unlink($path);
    }
    rmdir($folder);
}

$target = __DIR__ . '/.git';

if (is_dir($target)) {
    deleteFolder($target);
    echo "✅ Carpeta .git eliminada correctamente.";
} else {
    echo "⚠️ No se encontró la carpeta .git.";
}
?>
