# Documentation Map

| 文件路径 | 用途 | 读取时机 | 默认加载 |
| :--- | :--- | :--- | :--- |
| **入口层** | | | |
| [AI_ENTRY.md](../AI_ENTRY.md) | 项目宪法、加载策略、核心规范 | 每次任务开始 | **是** |
| [INDEX.md](INDEX.md) | 文档路由表、地图 | 查找文档时 | **是** |
| **热上下文层** | | | |
| [hot/current-focus.md](hot/current-focus.md) | 当前重点模块、阶段目标 | 每次任务开始 | **是** |
| [hot/progress.md](hot/progress.md) | 项目进度、已完成/待开发 | 每次任务开始 | **是** |
| **通用规范层** | | | |
| [ai/server-standard.md](ai/server-standard.md) | 后端分层、命名、ORM、API 结构、框架约束 | 后端开发、接口编写 | 否 |
| [ai/db-standard.md](ai/db-standard.md) | 数据库设计、命名规范 | 数据库修改、字段增加 | 否 |
| [ai/web-standard.md](ai/web-standard.md) | Vue3、Arco Design、Sa-Table 规范 | 前端页面开发 | 否 |
| [ai/multi-agent-standard.md](ai/multi-agent-standard.md) | 多 Agent 协作分工与流程 | 进行多端协同开发时 | 否 |
| **项目资料层** | | | |
| [project/project-brief.md](project/project-brief.md) | 项目背景、业务蓝图、迁移目标 | 了解业务架构 | 否 |
| [project/dev-plan.md](project/dev-plan.md) | 开发计划、迁移路线图 | 规划新任务 | 否 |
| [project/changelog.md](project/changelog.md) | 变更日志 | 回溯历史修改 | 否 |
| [project/decisions/](project/decisions/) | ADR (架构决策记录) | 查看重大决策背景 | 否 |
| **模块文档层** | | | |
| [modules/_template.md](modules/_template.md) | 业务模块文档模板 | 创建新模块文档时 | 否 |
| [modules/{module}.md](modules/{module}.md) | 具体业务模块文档 | 处理相关业务逻辑时 | 否 |
| **工具与自动化层** | | | |
| [scripts/](scripts/) | 自动化辅助脚本 | 初始化、扫描、提交校验 | 否 |
| [scripts/git_tools.php](scripts/git_tools.php) | Git 提交助手 | 生成中文提交日志 | 否 |
| **提示词模板层** | | | |
| [prompts/context-selector.md](prompts/context-selector.md) | 上下文选择助手 | 任务开始前 | 否 |
| [prompts/feature-task.md](prompts/feature-task.md) | 功能开发模板 | 开发新功能 | 否 |
| [prompts/bugfix-task.md](prompts/bugfix-task.md) | Bug 修复模板 | 修复 Bug | 否 |
| [prompts/debug-task.md](prompts/debug-task.md) | 深度排障模板 | 复杂问题定位 | 否 |
| [prompts/launch-checklist.md](prompts/launch-checklist.md) | 上线自检模板 | 任务交付前 | 否 |
| [prompts/wrap-up.md](prompts/wrap-up.md) | 自动化收尾模板 | 任务完成时 (中文日志) | 否 |
| [prompts/multi-agent-trigger.md](prompts/multi-agent-trigger.md) | 多角色协作启动口令 | 需要多角色配合时 | 否 |
