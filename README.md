# AI 知识库 (.ai)

这是一个专为 AI 编程工作流设计的工程化知识库体系。它通过分层存储和按需加载规则，旨在解决 AI 上下文爆炸问题，同时确保核心规范和项目进度的实时同步。

## 核心文件作用

| 文件名 | 作用描述 | 适用场景 |
| :--- | :--- | :--- |
| **[AI_ENTRY.md](./AI_ENTRY.md)** | **项目主入口 (宪法级)** | AI 启动时必读，包含技术栈、核心规范摘要和加载规则。 |
| **[AGENTS.md](./AGENTS.md)** | Agents/Antigravity 适配入口 | 针对智能体工具的快速引导文档。 |
| **[CLAUDE.md](./CLAUDE.md)** | Claude 适配入口 | 针对 Claude 系列模型的引导说明。 |
| **[.cursor/rules/](./.cursor/rules/project-core.mdc)** | Cursor 规则目录 | 包含 `.mdc` 规则文件，用于 Cursor 编辑器的全局约束。 |

## 目录结构说明

### 1. [docs/hot/](./docs/hot/) (热上下文层)
存放频繁变动且每次任务必读的信息。
- `current-focus.md`: 当前阶段的重点模块、目标和禁止事项。
- `progress.md`: 项目的整体进度、已完成项、待办项及最近决策。

### 2. [docs/ai/](./docs/ai/) (通用规范层)
存放各类技术标准，根据任务类型按需加载。
- `server-standard.md`: PHP 后端分层、API 结构、框架约束及环境规范。
- `web-standard.md`: Vue3、Arco Design 和 Sa-Table 前端开发避坑规范。
- `db-standard.md`: 数据库命名规范及表注释要求。
- `multi-agent-standard.md`: 多 Agent 协作分工与流程标准。

### 3. [docs/project/](./docs/project/) (项目资料层)
存放项目的背景信息和宏观计划。
- `project-brief.md`: 业务蓝图、核心架构说明。
- `dev-plan.md`: 项目演进路线图和开发计划。
- `decisions/`: ADR (架构决策记录) 目录，追踪重大技术决策。

### 4. [docs/modules/](./docs/modules/) (模块文档层)
每个业务模块独立的说明书。
- 包含模块职责、核心表结构、业务规则及代码位置。

### 5. [docs/prompts/](./docs/prompts/) (提示词模板层)
标准化的任务引导模板。
- `context-selector.md`: 任务开始前用于判断应加载哪些文件。
- `feature-task.md`/`bugfix-task.md`: 功能开发或 Bug 修复标准模板。
- `debug-task.md`: 深度排障模板，用于复杂问题定位。
- `wrap-up.md`: **自动化收尾模板**，强制中文 Git 日志与 CHANGELOG 更新。

### 6. [.ai/scripts/](./scripts/) (工具脚本层)
用于辅助 AI 开发的自动化脚本。
- `setup_project.php`: 项目初始化工具，引导填充占位符。
- `git_tools.php`: Git 提交助手，生成标准化中文提交日志。

### 7. [docs/context/](./docs/context/) (代码索引层)
辅助 AI 快速定位代码资源。
- `table-index.md`: 数据库表索引与用途对照表。

### 7. [docs/archive/](./docs/archive/) (归档层)
存放历史资料、备份内容（如原 `.agents` 目录内容）及过时的技术方案。

---

## 使用建议
1. **启动任务**: 无论使用哪种 AI 工具，请首先引用或阅读 `AI_ENTRY.md`。
2. **按需加载**: 遵循 `INDEX.md` 中的加载策略，不要一次性将整个 `docs` 目录丢给 AI。
3. **动态维护**: 任务完成后，请同步更新 `hot/progress.md` 或相关模块文档。
