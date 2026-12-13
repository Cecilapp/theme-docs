<?php
// Links the repository as `demo/themes/docs`, so the demo site uses the theme under development,
// and installs the component themes (Dark mode toggle and FlexSearch) in `demo/themes/`.
$themes = __DIR__ . DIRECTORY_SEPARATOR . 'themes';
@mkdir($themes, 0777, true);
$code = 0;

$target = dirname(__DIR__);
$link = $themes . DIRECTORY_SEPARATOR . 'docs';
if (file_exists($link)) {
    echo "Link already exists: $link\n";
} else {
    if (PHP_OS_FAMILY === 'Windows') {
        exec(sprintf('mklink /J %s %s', escapeshellarg($link), escapeshellarg($target)), $output, $code);
    } else {
        $code = symlink('../..', $link) ? 0 : 1;
    }
    echo $code === 0 ? "Linked $link -> $target\n" : "Unable to create $link\n";
}

foreach (['darkmodetoggle', 'flexsearch'] as $name) {
    $theme = $themes . DIRECTORY_SEPARATOR . $name;
    if (file_exists($theme)) {
        echo "Theme already installed: $theme\n";
        continue;
    }
    passthru(sprintf('git clone --quiet --depth 1 https://github.com/Cecilapp/theme-%s.git %s', $name, escapeshellarg($theme)), $cloneCode);
    echo $cloneCode === 0 ? "Installed $theme\n" : "Unable to install $theme\n";
    $code = $code ?: $cloneCode;
}

exit($code);
