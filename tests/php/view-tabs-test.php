<?php

define('ROOT', '/checkout with spaces');
define('ASSETS_PATH', 'assets');
define('SOURCE_TAB_MESSAGE', 'Source');
define('DOC_TAB_MESSAGE', 'Document');
define('URLFORDOCSINREPO', '');
define('URLFORDOCSINREPOOFFSET', 0);
define('URLFORREPO', '');

function renderTabs($file) {
    $dir = $file;
    $rootdir = pathinfo($dir);
    $filenameX = basename($dir);
    $keyName = 'r00t';
    $_SERVER['PHP_SELF'] = '/i.php';
    ob_start();
    include __DIR__ . '/../../vendor/cmacc-app/view-tabs.php';
    return ob_get_clean();
}

function expectLink($output, $link) {
    if (strpos($output, $link) === false) {
        fwrite(STDERR, "Expected link not found: $link\n");
        exit(1);
    }
}

putenv('CMACC_VSCODE_ROOT');
expectLink(renderTabs('/G/Test.md'), "href='vscode://file/checkout%20with%20spaces/Doc/G/Test.md'");

putenv('CMACC_VSCODE_ROOT=/local/checkout & files/');
expectLink(renderTabs('G/Test.md'), "href='vscode://file/local/checkout%20%26%20files/Doc/G/Test.md'");

putenv('CMACC_VSCODE_ROOT=');
if (strpos(renderTabs('G/Test.md'), 'vscode://') !== false) {
    fwrite(STDERR, "VS Code link should be hidden for an empty override\n");
    exit(1);
}

echo "VS Code link tests passed\n";
