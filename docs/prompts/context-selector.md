# Context Selector

## 用途
在开始任何任务前，请先判断并加载必要的上下文文件。

## 请输出以下内容
1. **任务类型**: {后端接口/数据库设计/前端页面/Bug修复/项目规划}
2. **涉及模块**: {例如 reservation, dispatch, user}
3. **建议加载文档**: 
    - [ ] `AI_ENTRY.md` (默认)
    - [ ] `docs/INDEX.md` (默认)
    - [ ] `docs/hot/current-focus.md` (默认)
    - [ ] `docs/ai/{relevant-standard}.md`
    - [ ] `docs/modules/{relevant-module}.md`
4. **建议查看代码**: {列出可能需要修改或参考的核心类/文件}
5. **禁止读取范围**: {例如无直接关联的模块、archive 目录}
6. **下一步执行建议**: {简述第一步该做什么}
