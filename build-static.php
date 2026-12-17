<?php

declare(strict_types=1);

/**
 * Generator output HTML statis ke folder dist/ untuk deployment Vercel.
 * Jalankan: php build-static.php
 */

$routes = [
    'beranda'     => ['file' => 'index.html', 'page' => '/index.php'],
    'dokumentasi' => ['file' => 'dokumentasi.html', 'page' => '/dokumentasi.php'],
];

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Forbidden');
}

foreach ($argv as $arg) {
    if (str_starts_with($arg, '--render=')) {
        $key = substr($arg, strlen('--render='));
        if (!isset($routes[$key])) {
            fwrite(STDERR, "Unknown route key: {$key}\n");
            exit(1);
        }

        chdir(__DIR__);
        $_SERVER['DOCUMENT_ROOT'] = __DIR__;
        $_SERVER['REQUEST_URI'] = '/' . ($key === 'beranda' ? '' : $key);

        ob_start();
        require __DIR__ . $routes[$key]['page'];
        $html = ob_get_clean();

        if (!is_string($html) || trim($html) === '') {
            fwrite(STDERR, "Empty output for {$key}\n");
            exit(1);
        }

        echo $html;
        exit(0);
    }
}

$distDir = __DIR__ . DIRECTORY_SEPARATOR . 'dist';
if (!is_dir($distDir) && !mkdir($distDir, 0775, true) && !is_dir($distDir)) {
    fwrite(STDERR, "Failed to create dist directory\n");
    exit(1);
}

$rewriteLinks = static function (string $html): string {
    $html = (string) preg_replace(
        '/\bhref=(["\'])(?:\.\/)?index\.php([?#][^"\']*)?\1/',
        'href=$1/$2$1',
        $html
    );
    $html = (string) preg_replace(
        '/\bhref=(["\'])(?:\.\/)?dokumentasi\.php([?#][^"\']*)?\1/',
        'href=$1/dokumentasi$2$1',
        $html
    );
    return $html;
};

foreach ($routes as $key => $spec) {
    $cmd = [
        PHP_BINARY,
        '-d',
        'error_reporting=' . E_ALL,
        '-d',
        'display_errors=1',
        __FILE__,
        '--render=' . $key,
    ];
    $descriptorSpec = [
        0 => ['pipe', 'r'],
        1 => ['pipe', 'w'],
        2 => ['pipe', 'w'],
    ];
    $proc = proc_open($cmd, $descriptorSpec, $pipes, __DIR__);
    if (!is_resource($proc)) {
        fwrite(STDERR, "Failed to spawn worker for {$key}\n");
        exit(1);
    }
    fclose($pipes[0]);
    $stdout = stream_get_contents($pipes[1]);
    $stderr = stream_get_contents($pipes[2]);
    fclose($pipes[1]);
    fclose($pipes[2]);
    $exitCode = proc_close($proc);

    if ($exitCode !== 0 || !is_string($stdout) || stripos($stdout, '<!DOCTYPE html>') === false) {
        fwrite(STDERR, "Render failed for {$key} (exit={$exitCode}): {$stderr}\n");
        exit(1);
    }

    if (preg_match('/\b(Fatal error|Parse error|Warning:|Notice:|Deprecated:)\b/i', $stderr . "\n" . $stdout, $m)) {
        fwrite(STDERR, "PHP error detected while rendering {$key}: {$m[0]}\n{$stderr}\n");
        exit(1);
    }

    $rendered = $rewriteLinks($stdout);

    if (preg_match('/\bhref=(["\'])[^"\']+\.php(?:[?#][^"\']*)?\1/i', $rendered, $phpLink)) {
        fwrite(STDERR, "Unrewritten .php link found in {$key}: {$phpLink[0]}\n");
        exit(1);
    }

    $outPath = $distDir . DIRECTORY_SEPARATOR . $spec['file'];
    if (file_put_contents($outPath, $rendered) === false) {
        fwrite(STDERR, "Failed writing {$outPath}\n");
        exit(1);
    }

    echo sprintf("[OK] %s -> dist/%s (%d bytes)\n", $key, $spec['file'], strlen($rendered));
}

foreach (['robots.txt', 'sitemap.xml'] as $staticMetaFile) {
    $srcPath = __DIR__ . DIRECTORY_SEPARATOR . $staticMetaFile;
    $dstPath = $distDir . DIRECTORY_SEPARATOR . $staticMetaFile;
    if (is_file($srcPath)) {
        if (!copy($srcPath, $dstPath)) {
            fwrite(STDERR, "Failed copying {$staticMetaFile} to dist/\n");
            exit(1);
        }
        echo sprintf("[OK] %s -> dist/%s (%d bytes)\n", $staticMetaFile, $staticMetaFile, filesize($dstPath));
    }
}
