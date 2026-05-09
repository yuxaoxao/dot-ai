# Vue3 & Arco Design 前端开发规范

## 1. Sa-Table 深度定制
- **导入功能**: 自定义多套导入逻辑时，需关闭默认配置，使用插槽 `<template #tableAfterButtons>` 手写 `a-upload`。
- **空数据容错**: 严禁在 `render` 函数返回默认值。使用具名插槽重写显示逻辑，如 `record.field || '-'`。
- **字典解析**: 优先使用内建解析 `{ type: 'dict', dict: 'key' }`。

## 2. 表单与布局
- **布局**: 弹窗内表单字段严格两两配对成行（`:span="12"`）。
- **流式优化**: 多 `v-if` 控件建议合并在同一个 `a-row` 中，防止留白。
- **动态必填**: `rules` 必须使用 `computed()` 包裹以响应状态切换。

## 3. 请求与弹窗
- **报错处理**: 只处理 `res.code === 200`，报错由全局拦截器处理，严禁私自 `Message.error`。
- **Loading**: `open()` 弹窗时先显示 Loading，待异步数据加载完后再解除。
- **Modal 收尾**: `before-ok` 成功后立刻 `return`，防止执行 `done(false)` 导致状态回滚。

## 4. 图表渲染 (ECharts)
- **尺寸防错**: 使用 `chartsReady` 状态位结合 `nextTick()` + `setTimeout(300)` 挂载。
- **容器高度**: 必须给 `<v-chart>` 设置明确的物理像素高度（如 `height: 260px`）。

## 5. 安全与防御
- **链式调用**: 展示数值时使用 `(record.val || 0).toFixed(1)` 包装。
- **敏感操作**: 管理员编辑密码应为新增必填、编辑选填。
