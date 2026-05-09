<?php
/**
 * AI Git Commit Helper
 * Generates a Chinese commit message suggestion.
 * Usage: php84 .ai/scripts/git_tools.php
 */

$stagedFiles = shell_exec('git diff --cached --name-only');

if (!$stagedFiles) {
    echo "提示: 没有暂存的文件。请先执行 git add .\n";
    exit;
}

$files = explode("\n", trim($stagedFiles));
$modules = [];

foreach ($files as $file) {
    if (strpos($file, '.ai/docs/ai/') !== false) $modules[] = 'Doc';
    elseif (strpos($file, '.ai/') !== false) $modules[] = 'AI';
    elseif (strpos($file, 'app/controller/') !== false) $modules[] = 'Controller';
    elseif (strpos($file, 'app/logic/') !== false) $modules[] = 'Logic';
    elseif (strpos($file, 'admin-vue/') !== false) $modules[] = 'Web';
    else $modules[] = 'Core';
}

$module = count(array_unique($modules)) === 1 ? $modules[0] : 'Common';

echo "--- 建议的 Git 提交指令 (中文) ---\n";
echo "git commit -m \"[$module] 简要描述本次修改\"\n";
echo "-----------------------------------\n";
echo "注意: 必须使用中文描述！\n";
