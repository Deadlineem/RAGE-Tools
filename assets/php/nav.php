<?php
// Determine the current page for active-state detection
$currentScript = basename($_SERVER['SCRIPT_NAME']); // e.g. "rdr2.php", "index.php"
$isHomePage = ($currentScript === 'index.php' || $currentScript === '');

// Helper to check if any child in a group is active
function isGroupActive($scripts) {
    global $currentScript;
    return in_array($currentScript, $scripts);
}

$navItems = [
    'home' => [
        'label' => '🏠 Home',
        'url' => './',
        'active' => $isHomePage
    ],
    'gta' => [
        'label' => '🚗 GTA',
        'url' => '#', // Dropdown toggle, not an actual link
        'active' => isGroupActive(['gta4.php', 'gta5.php', 'gta6.php']),
        'submenu' => [
            ['label' => '💽 GTA6 Natives', 'url' => 'gta6.php'],
            ['label' => '💽 GTA5 Natives', 'url' => 'gta5.php'],
            ['label' => '💽 GTA4 Natives', 'url' => 'gta4.php'],
        ]
    ],
    'rdr' => [
        'label' => '🤠 RDR',
        'url' => '#',
        'active' => isGroupActive(['rdr.php', 'rdr2.php']),
        'submenu' => [
            ['label' => '💽 RDR2 Natives', 'url' => 'rdr2.php'],
            ['label' => '💽 RDR Natives', 'url' => 'rdr.php'],
        ]
    ],
    'mp3' => [
        'label' => '🔫 Max Payne 3',
        'url' => 'mp3.php',
        'active' => ($currentScript === 'mp3.php')
    ],
    'mncla' => [
        'label' => '🏎️ Midnight Club LA',
        'url' => 'mncla.php',
        'active' => ($currentScript === 'mncla.php')
    ],
    'utilities' => [
        'label' => '🛠️ Utilities',
        'url' => '#',
        'active' => isGroupActive(['creator.php', 'converter.php']),
        'submenu' => [
            ['label' => '⚡ Script Generator', 'url' => 'creator.php'],
            ['label' => '♻️ List Converter', 'url' => 'converter.php'],
        ]
    ],
    'github' => [
        'label' => '🐙 Github',
        'url' => 'https://github.com/Deadlineem/RAGE-Tools',
        'active' => false
    ]
];
?>