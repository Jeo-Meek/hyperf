# Hyperf 框架项目总结

## 项目概述

**Hyperf** 是一个基于 Swoole/Swow 协程的高性能、高灵活性的渐进式 PHP CLI 框架。它专注于超高速度和灵活性，为构建微服务或中间件提供了便捷的解决方案。

### 基本信息

- **项目名称**: hyperf/hyperf
- **开源协议**: MIT
- **官方网站**: https://hyperf.io
- **官方文档**: https://hyperf.wiki
- **源代码仓库**: https://github.com/hyperf/hyperf

## 技术栈

### 运行环境要求

- **操作系统**: Linux, OS X, Cygwin, WSL, Windows
- **PHP 版本**: >= 7.4
- **Swoole 版本**: >= 4.5 或 Swow
- **必需扩展**: bcmath, json, redis

### 核心技术

1. **协程技术**: 基于 Swoole/Swow 协程实现高并发处理
2. **依赖注入 (DI)**: 基于 PSR-11 标准的强大依赖注入容器
3. **面向切面编程 (AOP)**: 支持 AOP 和注解驱动开发
4. **事件系统**: 基于 PSR-14 的事件管理器
5. **中间件**: 基于 PSR-15 的中间件系统
6. **PSR 标准**: 所有核心组件严格遵循 PSR 标准

## 项目架构

### Monorepo 结构

项目采用 Monorepo 架构，包含 90 个组件模块，所有组件位于 `src/` 目录下：

```
hyperf/
├── bin/                    # 可执行脚本
├── docs/                   # 多语言文档（zh-cn, zh-hk, zh-tw, en）
├── src/                    # 90个组件源代码
├── bootstrap.php           # 框架启动引导文件
├── composer.json           # 项目依赖配置
└── phpunit.xml            # 单元测试配置
```

### 组件分类

#### 1. 服务器组件
- **http-server**: HTTP 服务器
- **websocket-server**: WebSocket 服务端
- **websocket-client**: WebSocket 客户端
- **grpc-server**: gRPC 服务端
- **grpc-client**: gRPC 客户端
- **json-rpc**: JSON-RPC 服务端及客户端
- **rpc-server / rpc-client**: RPC 服务端及客户端
- **socketio-server**: Socket.IO 服务器
- **graphql**: GraphQL 支持

#### 2. 数据库与缓存
- **database**: 数据库组件（协程版 Eloquent ORM）
- **db-connection**: 数据库连接池
- **db**: 数据库基础组件
- **redis**: 协程版 Redis 客户端
- **cache**: 缓存组件（基于 PSR-16）
- **model-cache**: 自动模型缓存
- **elasticsearch**: Elasticsearch 客户端

#### 3. 消息队列
- **amqp**: AMQP 组件（RabbitMQ）
- **async-queue**: 异步队列
- **kafka**: Kafka 消息队列
- **nsq**: NSQ 消息队列
- **nats**: Nats 消息队列

#### 4. 服务治理与分布式
- **service-governance**: 服务治理
- **service-governance-consul**: Consul 服务治理
- **service-governance-nacos**: Nacos 服务治理
- **consul**: Consul 客户端
- **nacos**: Nacos 客户端
- **etcd**: ETCD 客户端
- **circuit-breaker**: 熔断器
- **rate-limit**: 限流器（基于令牌桶算法）
- **load-balancer**: 负载均衡
- **retry**: 重试组件

#### 5. 配置中心
- **config**: 配置组件
- **config-center**: 配置中心基础组件
- **config-apollo**: Apollo 配置中心
- **config-aliyun-acm**: 阿里云 ACM 应用配置管理
- **config-etcd**: ETCD 配置中心
- **config-nacos**: Nacos 配置中心
- **config-zookeeper**: Zookeeper 配置中心

#### 6. 可观测性
- **tracer**: 链路追踪（Zipkin/Jaeger OpenTracing）
- **metric**: 指标监控
- **logger**: 日志组件（基于 Monolog）
- **swoole-tracker**: Swoole Tracker 集成

#### 7. 任务与进程管理
- **crontab**: 秒级定时任务
- **task**: 任务组件
- **process**: 自定义进程
- **signal**: 信号处理

#### 8. 核心功能组件
- **framework**: 框架核心
- **di**: 依赖注入容器
- **event**: 事件系统
- **dispatcher**: 调度器
- **command**: 命令行组件
- **contract**: 契约/接口定义
- **utils**: 工具类库
- **pool**: 通用连接池

#### 9. 视图与验证
- **view**: 视图组件
- **view-engine**: 视图引擎（支持 Blade/Smarty/Twig/Plates/ThinkTemplate）
- **validation**: 验证器
- **translation**: 国际化翻译
- **resource**: 资源转换
- **resource-grpc**: gRPC 资源转换

#### 10. 其他工具组件
- **snowflake**: Snowflake 全局 ID 生成器
- **swagger**: Swagger 文档生成
- **guzzle**: 协程版 Guzzle HTTP 客户端
- **filesystem**: 文件系统（支持阿里云 OSS、S3 等）
- **session**: 会话管理
- **super-globals**: 超全局变量
- **constants**: 常量管理
- **exception-handler**: 异常处理
- **paginator**: 分页器
- **testing**: 测试工具
- **devtool**: 开发工具
- **ide-helper**: IDE 辅助工具
- **watcher**: 文件监听器
- **phar**: Phar 打包
- **memory**: 内存管理
- **macroable**: 宏功能
- **dag**: 有向无环图
- **rpn**: 逆波兰表达式
- **reactive-x**: ReactiveX 支持
- **scout**: 全文搜索

## 核心特性

### 1. 超高性能

基于 Swoole/Swow 协程，相比传统 PHP-FPM 框架有质的性能提升：

**性能测试（阿里云 8 核 16G）**:
```
wrk -c 1024 -t 8 http://127.0.0.1:9501/
Requests/sec: 103,921.49
Transfer/sec: 18.83MB
```

### 2. 协程支持

- 所有 I/O 操作均为协程版本
- 避免传统 PHP 同步阻塞问题
- 支持海量并发连接

### 3. 依赖注入与 AOP

- 强大的 PSR-11 依赖注入容器
- 组件和类均可插拔和可替换
- 支持注解驱动和 AOP 面向切面编程
- AST 抽象语法树扫描和处理

### 4. 微服务架构

- 完整的服务治理能力
- 多种 RPC 协议支持（JSON-RPC, gRPC）
- 服务注册与发现
- 负载均衡和熔断降级
- 分布式链路追踪

### 5. 丰富的组件生态

- 90+ 个官方组件
- 所有组件基于 PSR 标准
- 组件可独立使用
- ConfigProvider 自动装配

## 开发工具链

### 代码质量工具

- **PHPUnit**: 单元测试（1120+ 测试用例，3369+ 断言）
- **PHPStan**: 静态分析（Level 5）
- **PHP-CS-Fixer**: 代码风格检查和修复
- **PHP_CodeSniffer**: 代码规范检查

### 可用脚本

```bash
# 运行测试
composer test

# 代码覆盖率测试
composer test-coverage

# 代码风格修复
composer cs-fix

# 静态分析
composer analyse

# JSON 文件格式化
composer json-fix
```

### Bin 工具

项目提供多个便捷的命令行工具：
- 组件发布脚本
- Splitsh 包分发
- IDE 辅助生成器
- 协程友好的测试运行器

## 文档系统

项目维护了高质量的多语言文档：

- **简体中文** (zh-cn)
- **繁体中文-香港** (zh-hk)
- **繁体中文-台湾** (zh-tw)
- **英文** (en)

文档托管在 https://hyperf.wiki

## Hyperf 生态

### 官方扩展项目

1. **Nano** (https://github.com/hyperf/nano)
   - 零配置、无骨架、极小化的 Hyperf 发行版
   - 单个 PHP 文件即可快速搭建应用

2. **GoTask** (https://github.com/hyperf/gotask)
   - Go 进程作为 Swoole 边车 (Sidecar)
   - 通过 IPC 进程通讯投递任务到 Go 处理
   - Go 语言版的 Swoole TaskWorker

3. **Jet** (https://github.com/hyperf/jet)
   - 统一模型的 RPC 客户端
   - 内置 JSONRPC 协议
   - 可用于所有 PHP 环境（PHP-FPM 和 Swoole/Hyperf）

## 应用场景

Hyperf 适用于以下场景：

1. **Web 服务**: 高性能 Web API 服务
2. **微服务架构**: 构建分布式微服务系统
3. **网关服务**: API 网关、服务网关
4. **分布式中间件**: 消息队列、任务调度等
5. **游戏服务器**: 实时游戏服务端
6. **物联网 (IoT)**: IoT 设备通信服务
7. **WebSocket 应用**: 实时通信应用
8. **RPC 服务**: 高性能 RPC 服务

## 生产就绪

- 2019年6月20日正式对外开放前已在生产环境验证
- 众多大型互联网企业生产环境稳定运行
- 完善的单元测试覆盖
- 持续的社区维护和更新
- 活跃的开发者社区

## 主要依赖

### 必需依赖 (PSR 标准)

- psr/container: 依赖注入容器接口
- psr/event-dispatcher: 事件调度器接口
- psr/http-message: HTTP 消息接口
- psr/http-server-middleware: HTTP 服务器中间件接口
- psr/log: 日志接口
- psr/simple-cache: 简单缓存接口

### 重要开发依赖

- **Symfony 组件**: console, event-dispatcher, finder, property-access, serializer
- **Doctrine 组件**: annotations, inflector, instantiator
- **数据库客户端**: elasticsearch, predis
- **消息队列**: php-amqplib, longlang/phpkafka
- **gRPC**: grpc/grpc, google/protobuf
- **追踪**: jonahgeorge/jaeger-client-php, opentracing/opentracing
- **HTTP 客户端**: guzzlehttp/guzzle
- **视图引擎**: twig/twig, smarty/smarty, league/plates
- **文件系统**: league/flysystem
- **工具类**: monolog/monolog, nesbot/carbon, nikic/fast-route

## 持续集成

- **Travis CI**: .travis.yml
- **GitHub Actions**: PHPUnit 自动化测试
- 代码质量检查流程
- 自动化发布流程

## 社区与贡献

- **安全漏洞报告**: group@hyperf.io
- **代码贡献者**: [GitHub Contributors](https://github.com/hyperf/hyperf/graphs/contributors)
- **资金赞助**: 接受组织和个人赞助
- **贡献指南**: CONTRIBUTING.md

## 变更日志

项目维护详细的变更日志：
- CHANGELOG.md: 主要版本变更
- CHANGELOG-2.0.md: 2.0 版本变更
- CHANGELOG-2.1.md: 2.1 版本变更
- CHANGELOG-2.2.md: 2.2 版本变更

## 总结

Hyperf 是一个成熟的、生产就绪的高性能 PHP 协程框架，具有以下显著优势：

1. **性能卓越**: 基于协程的超高性能，吞吐量远超传统框架
2. **架构优雅**: 完善的依赖注入、AOP、事件驱动设计
3. **组件丰富**: 90+ 个开箱即用的高质量组件
4. **标准化**: 严格遵循 PSR 标准，组件可独立使用
5. **微服务友好**: 完整的微服务解决方案
6. **开发体验**: 丰富的开发工具和完善的文档
7. **生产验证**: 众多企业生产环境验证
8. **活跃社区**: 持续更新和社区支持

Hyperf 为 PHP 开发者提供了一个现代化的、高性能的框架选择，特别适合构建微服务架构和高并发应用。
