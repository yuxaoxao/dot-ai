<?php
/**
 * AI Knowledge Base Project Setup Script
 * Usage: php84 .ai/scripts/setup_project.php
 */

$entryFile = __DIR__ . '/../AI_ENTRY.md';

if (!file_exists($entryFile)) {
    die("Error: AI_ENTRY.md not found at $entryFile\n");
}

echo "--- AI Knowledge Base Setup ---\n";

$content = file_get_contents($entryFile);

// Simple replacement logic
$replacements = [
    '{Project Name}' => '请输入项目名称: ',
    '{Stack, e.g., PHP 8.4 + SaiAdmin 5.x + Webman + MySQL + Vue3}' => '请输入技术栈描述: ',
    '{Core Project Goal}' => '请输入核心项目目标: ',
];

$newContent = $content;

foreach ($replacements as $placeholder => $prompt) {
    if (strpos($newContent, $placeholder) !== false) {
        echo $prompt;
        $input = trim(fgets(STDIN));
        if ($input !== '') {
            $newContent = str_replace($placeholder, $input, $newContent);
        }
    }
}

if ($newContent !== $content) {
    file_put_contents($entryFile, $newContent);
    echo "Success: AI_ENTRY.md updated.\n";
} else {
    echo "No placeholders found or no changes made.\n";
}

echo "Setup complete.\n";
