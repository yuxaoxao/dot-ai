# AI_ENTRY.md

## 1. 项目概况
- **项目名称**: {Project Name}
- **技术栈**: {Stack, e.g., PHP 8.4 + SaiAdmin 5.x + Webman + MySQL + Vue3}
- **核心目标**: {Core Project Goal}

## 2. AI 加载规则 (必读)
为避免上下文爆炸，请遵循以下加载策略：

### 默认加载 (每次任务必读)
- `.ai/AI_ENTRY.md` (本文档)
- `.ai/docs/INDEX.md` (文档索引)
- `.ai/docs/hot/current-focus.md` (当前重点)
- `.ai/docs/hot/progress.md` (项目进度)

### 按需加载 (根据任务类型)
- **后端开发**: `docs/ai/server-standard.md`, `docs/modules/{module}.md`
- **前端开发**: `docs/ai/web-standard.md`, `docs/modules/{module}.md`
- **数据库设计**: `docs/ai/db-standard.md`, `docs/context/table-index.md`
- **Bug 修复**: 相关代码文件, 相关模块文档

## 3. 强制开发规范摘要
- **分层模式**: `Controller -> Logic -> Repository` 三层隔离。
- **命名规范**: 目录/路由小写蛇形，类名大驼峰，方法/变量小写驼峰。
- **环境红线**: 必须显式指定 PHP 版本执行命令（如 `php84`）。
- **禁止事项**: 
    - 严禁在 Controller 编写复杂业务逻辑。
    - 严禁私自修改公共返回结构。
    - 严禁绕过权限体系。
    - 严禁在未确认字段含义时修改 DB。
- **事务处理**: 涉及多表写入必须开启事务。
- **状态管理**: 必须使用 Enum 或常量类，涉及流转需说明路径。

## 4. 任务执行 SOP
为保证质量，所有任务必须遵循以下标准化流程：

### 4.1 方案设计 (设计阶段)
- **确认事实**: 开始前先通过 `ls`, `view_file`, `grep_search` 确认当前代码实现及数据结构。
- **输出方案**: 修改代码前必须输出“问题原因 + 修改计划”，获准后再编码。

### 4.2 编码实施 (开发阶段)
- **分层遵循**: 严格遵守 `Controller -> Logic -> Repository` 规范。
- **注释补全**: 修改核心逻辑必须补充代码内注释。
- **安全检查**: 检查输入过滤、权限校验、事务边界。

### 4.3 结果核对 (验收阶段)
- **质量总结**: 说明修改的文件、核心逻辑变更、潜在风险点及测试建议。
- **更新进度**: 任务完成后，同步更新 `.ai/docs/hot/progress.md`。

### 4.4 任务收尾 (Wrap-up)
- **指令触发**: 当用户输入“收尾”时，必须加载 `docs/prompts/wrap-up.md`。
- **日志沉淀**: 自动总结变更并更新项目根目录的 `CHANGELOG.md`。
- **Git 规范**: **必须使用中文编写提交日志**，格式为 `[模块名] 描述`。
- **避坑指南**: 将踩过的坑记录到相关标准的“避坑”章节。

## 5. 协作模式
- **标准模式 (默认)**: 单个 AI 独立完成任务，遵循上述 SOP。
- **多 Agent 协作模式**: 
    - **适用场景**: 涉及多端变更、大规模重构或复杂架构调整。
    - **启动方式**: 当用户要求“多 Agent 协作”时，加载 `docs/ai/multi-agent-standard.md`。
    - **核心角色**: 架构师 (`architect_manager`) 总控，后端、前端实施，审计验收。

## 6. 文档优先级
1. `AI_ENTRY.md` (宪法级)
2. `docs/hot/` (实时级)
3. `docs/ai/` (规范级)
4. `docs/project/` (背景级)
