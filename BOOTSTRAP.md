# AI 知识库初始化指南 (Bootstrap)

如果你在一个新项目中使用这套规范，请按照以下步骤操作，让 AI 自动完成初始化。

## 第一步：复制目录
将 `.ai` 整个目录复制到新项目的根目录下。

## 第二步：执行 AI 初始化指令
在 AI 聊天窗口输入以下提示词：

> **提示词模板：**
> 
> 我已在项目中引入了 `.ai` 规范目录。请你：
> 1. 阅读 `.ai/AI_ENTRY.md` 了解基础规则。
> 2. **优先尝试运行 `php84 .ai/scripts/setup_project.php`** 来交互式填充 `AI_ENTRY.md` 中的占位符。
> 3. 初始化 `docs/hot/current-focus.md` 和 `docs/hot/progress.md`。
> 4. 确保后续所有的任务跟踪、文档更新、**任务收尾 (Wrap-up)** 都严格落在 `.ai/` 目录下。

## 第三步：设置编辑器规则 (可选)
如果你使用的是 Cursor，请确保 `.cursor/rules/project-core.mdc` 已存在。它会自动引导 AI 在后续对话中遵循这套规范。

---

## 自动落盘原则
在 `AI_ENTRY.md` 中已经明确规定：**所有的文档回写必须发生在 `.ai/` 目录**。
AI 在执行任务后，会自动更新 `docs/hot/progress.md` 或相关模块文档，无需人工干预。
