# ADR-0001: 知识库重构与通用化治理

* **Status**: Accepted
* **Decider**: Antigravity & User
* **Date**: 2026-04-28

## Context and Problem Statement

随着项目的推进，`.ai` 知识库积累了大量碎片化规范（backend, saiadmin, api, task 等），且包含了大量项目特定的“双写 (DualWrite)”和“迁移同步”逻辑。这导致 AI 加载上下文负担重，且难以直接复用到其他项目中。

## Decision Drivers

* 提升 AI 处理任务的效率（减少上下文分片）。
* 降低知识库维护成本。
* 增强知识库的通用性。

## Considered Options

1. **保持现状**: 继续分片存储。
2. **轻量合并**: 仅合并部分文档，保留业务逻辑。
3. **彻底重构与去业务化 (Chosen)**: 按照角色（Server/Web）整合规范，剔除业务残留，建立分层架构。

## Decision Outcome

选择了 **Option 3**。将所有后端规范合并为 `server-standard.md`，前端合并为 `web-standard.md`，并将 SOP 流程直接并入 `AI_ENTRY.md`。

### Consequences

* **Positive**: 
    * 后端 AI 只需加载一个规范文件。
    * 知识库现在可以快速“开箱即用”到新项目。
    * 强制执行标准 SOP 的能力增强。
* **Negative**: 
    * 现有依赖旧路径的自动化工具（如有）需要更新。

## Links

* [AI_ENTRY.md](../../AI_ENTRY.md)
* [server-standard.md](../../ai/server-standard.md)
