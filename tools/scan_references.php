<?php
// Simple repo reference scanner
// Scans target directories and reports files that are not referenced anywhere in the workspace (naive string match)
$base = realpath(__DIR__ . '/../');
$targets = [
    'app/Views',
    'public/js',
    'public/css',
    'app/Helpers',
    'app/Controllers',
    'app/Models'
];
$extensions = ['php','js','css'];
$files = [];
foreach ($targets as $t) {
    $dir = $base . DIRECTORY_SEPARATOR . $t;
    if (!is_dir($dir)) continue;
    $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));
    foreach ($it as $f) {
        if ($f->isFile()) {
            $path = str_replace($base . DIRECTORY_SEPARATOR, '', $f->getPathname());
            $ext = pathinfo($path, PATHINFO_EXTENSION);
            if (!in_array($ext, $extensions)) continue;
            $files[] = $path;
        }
    }
}
// read all workspace files into memory (only text files)
$allFiles = [];
$it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($base));
foreach ($it as $f) {
    if ($f->isFile()) {
        $p = $f->getPathname();
        $ext = pathinfo($p, PATHINFO_EXTENSION);
        // only read text-like files
        $allow = ['php','js','css','html','json','xml','md'];
        if (!in_array($ext, $allow)) continue;
        $content = @file_get_contents($p);
        if ($content === false) $content = '';
        $allFiles[$p] = $content;
    }
}

function isReferenced($needle, $allFiles, $selfPath) {
    $needleEsc = preg_quote($needle, '/');
    foreach ($allFiles as $path => $content) {
        if ($path === $selfPath) continue;
        if (preg_match('/' . $needleEsc . '/i', $content)) return true;
    }
    return false;
}

$report = [];
foreach ($files as $f) {
    $basename = basename($f);
    $noExt = preg_replace('/\.[^.]+$/','',$basename);
    $fullPath = $base . DIRECTORY_SEPARATOR . $f;
    $referenced = false;
    // check several tokens: basename, noExt, view('path'), base_url('js/<name>')
    $tokens = [$basename, $noExt, str_replace('app\\Views\\','',str_replace('/','\\',$f)), str_replace('app/Views/','', $f)];
    foreach ($tokens as $tk) {
        if (trim($tk)==='') continue;
        if (isReferenced($tk, $allFiles, $fullPath)) { $referenced = true; break; }
    }
    $report[$f] = $referenced;
}

// Print results
echo "Reference scan report:\n";
$unused = [];
foreach ($report as $path => $used) {
    if (!$used) $unused[] = $path;
}

echo "Total scanned: " . count($report) . "\n";
echo "Potentially unreferenced files: " . count($unused) . "\n\n";
if (count($unused)>0) {
    foreach ($unused as $u) {
        echo " - " . $u . "\n";
    }
} else {
    echo "No obvious unreferenced files found by the heuristic.\n";
}

// Also report duplicate file contents within scanned targets
echo "\nDuplicate content check (within scanned targets):\n";
$hashMap = [];
foreach ($files as $f) {
    $p = $base . DIRECTORY_SEPARATOR . $f;
    $c = @file_get_contents($p);
    $h = sha1($c);
    $hashMap[$h][] = $f;
}
$dups = array_filter($hashMap, function($arr){ return count($arr)>1; });
if (!$dups) { echo "No exact duplicate files detected.\n"; }
else {
    foreach ($dups as $h => $group) {
        echo "Duplicate group:\n";
        foreach ($group as $g) echo "  - $g\n";
    }
}

echo "\nScan complete. Note: this is a heuristic; some files may be referenced dynamically. Review before deletion.\n";
