# Server-side Backend Standard (PHP & Webman)

本规范整合了 PHP 后端开发、SaiAdmin 框架约束及 API 接口设计要求，是所有后端任务的通用准则。

## 1. 环境红线
- **PHP 版本**: 必须使用 `php84` 执行所有 CLI 命令。
- **Composer**: 必须使用 `php84c`。
- **禁止**: 严禁直接使用系统默认的 `php` 或 `composer` 命令。

## 2. 核心架构与命名
### 2.1 分层模式
- **Controller**: 只负责接收参数、基础校验（Validate）和返回响应。严禁编写复杂业务逻辑。
- **Logic**: 负责核心业务编排、规则计算、事务处理。禁止直接写数据库。
- **Repository**: 专职处理数据持久化及外部数据源切换（如缓存逻辑）。
- **Model**: 仅负责 ORM 映射和基础查询作用域。

### 2.2 命名与目录
- **目录/路由**: 小写蛇形 (`snake_case`)。
- **类名/文件名**: 大驼峰 (`PascalCase`)。
- **方法/变量**: 小写驼峰 (`camelCase`)。
- **代码位置**: 统一放在 `app/module/模块名/` 下。

## 3. API 接口规范
### 3.1 响应结构
所有接口必须返回统一的 JSON 结构：
```json
{
    "code": 200,
    "msg": "success",
    "data": { ... }
}
```
- **200**: 业务成功。
- **400**: 请求参数错误。
- **401**: 未授权/会话过期。
- **500**: 服务端异常。

### 3.2 路由语义
- **语义化**: 路由遵循 `/admin/{module}/{business-name}/{action}` 或 `/api/{module}/...`。
- **动词对齐**: 查询用 `GET`，新增用 `POST`，更新用 `PUT/POST`，删除用 `DELETE`。

### 3.3 参数校验
- 所有入参必须在 Controller 层通过 `Validate` 类或方法进行校验。
- 严禁透传原始输入到 Logic 或 Repository 层。

## 4. ORM 与数据库操作
- **ThinkORM**: 默认使用 `protected $name`，不要使用 `$table`。
- **CRUD**: 默认通过 Model 完成，避免散落的 `Db::table(...)` 调用。
- **数据字典**: 数据库表和字段必须保持中文注释。
- **事务处理**: 涉及多表写入必须开启事务。

## 5. SaiAdmin 框架约束
- **路由**: 优先使用 Webman 原生注解路由。
- **内置方法**: 使用 `changeStatus` 等 SaiAdmin 内置方法名时，HTTP 动词要与底层约定保持一致。
- **Controller 继承**: 
    - 继承 `BaseController` 时，不要重新声明父类已有的 `$logic`、`$validate`。
    - 在子类构造函数中赋值，避免 Typed/Readonly 冲突导致的编译错误。

## 6. 开发前自检
1. 这是真问题还是想象出来的问题？
2. 有没有更简单的方案？
3. 会破坏什么现有行为？
4. 接口返回数值时，如果是 null 是否已处理为默认值？
