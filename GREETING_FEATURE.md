# 中文问候功能 (Chinese Greeting Feature)

这个功能为 Hyperf 框架添加了完整的中文问候支持，包括多种问候场景和个性化选项。

## 功能概述

- ✅ 支持中文和英文双语问候
- ✅ 基本问候语（你好、欢迎、再见、谢谢）
- ✅ 时间段问候（早上好、下午好、晚上好）
- ✅ 个性化问候（带姓名参数）
- ✅ 不同正式程度的问候（正式、非正式、友好）
- ✅ 社交问候语（很高兴认识你、你好吗？）
- ✅ 完整的示例代码和测试
- ✅ HTTP API 控制器示例

## 文件结构

```
├── storage/languages/
│   ├── zh_CN/
│   │   └── greeting.php          # 中文问候语文件
│   └── en/
│       └── greeting.php          # 英文问候语文件
├── config/autoload/
│   └── translation.php           # 翻译组件配置
├── src/translation/src/
│   ├── GreetingService.php       # 问候服务类
│   └── GreetingController.php    # HTTP API 控制器
├── src/translation/tests/
│   └── GreetingServiceTest.php   # 单元测试
├── examples/
│   └── greeting-demo.php         # 演示脚本
└── docs/zh-cn/
    └── greeting-example.md       # 使用文档
```

## 快速开始

### 1. 基本使用

```php
use Hyperf\Translation\Example\GreetingService;

// 通过依赖注入获取服务
$greetingService = $container->get(GreetingService::class);

// 基本问候
echo $greetingService->sayHello();        // 输出: 你好
echo $greetingService->sayWelcome();      // 输出: 欢迎
echo $greetingService->sayGoodbye();      // 输出: 再见
```

### 2. 个性化问候

```php
echo $greetingService->sayHelloTo('张三');        // 输出: 你好，张三
echo $greetingService->welcomeUser('李四');       // 输出: 欢迎，李四
echo $greetingService->sayNiceToMeetYou('王五');  // 输出: 很高兴认识你，王五
```

### 3. 时间段问候

```php
echo $greetingService->getTimeBasedGreeting(); // 根据当前时间自动选择
echo $greetingService->sayGoodMorning();       // 输出: 早上好
echo $greetingService->sayGoodAfternoon();     // 输出: 下午好
echo $greetingService->sayGoodEvening();       // 输出: 晚上好
```

### 4. 不同正式程度

```php
echo $greetingService->getFormalGreeting();     // 输出: 您好
echo $greetingService->getInformalGreeting();   // 输出: 你好
echo $greetingService->getFriendlyGreeting();   // 输出: 嗨！
```

## HTTP API 端点

功能提供了完整的 HTTP API 支持：

- `GET /greeting/hello` - 基本问候
- `GET /greeting/hello/{name}` - 个性化问候
- `GET /greeting/welcome` - 欢迎消息
- `GET /greeting/time-based` - 基于时间的问候
- `GET /greeting/formal` - 正式问候
- `GET /greeting/informal` - 非正式问候
- `GET /greeting/friendly` - 友好问候
- `GET /greeting/all` - 所有问候语

## 配置

在 `config/autoload/translation.php` 中配置：

```php
<?php
return [
    'locale' => 'zh_CN',                    // 默认语言
    'fallback_locale' => 'en',               // 回退语言
    'path' => BASE_PATH . '/storage/languages', // 语言文件路径
];
```

## 测试

运行单元测试：

```bash
php bin/hyperf.php unit-test src/translation/tests/GreetingServiceTest.php
```

## 演示

运行演示脚本：

```bash
php examples/greeting-demo.php
```

## 支持的问候语

### 中文 (zh_CN)
- 你好、欢迎、再见、谢谢
- 早上好、下午好、晚上好
- 您好、嗨！
- 很高兴认识你、你好吗？

### 英文 (en)
- Hello、Welcome、Goodbye、Thank you
- Good morning、Good afternoon、Good evening
- Hello、Hi、Hey!
- Nice to meet you、How are you?

## 扩展

你可以轻松扩展这个功能：

1. **添加新语言**: 在 `storage/languages/` 下创建新的语言文件夹
2. **添加新问候语**: 编辑语言文件，添加新的键值对
3. **添加新方法**: 在 `GreetingService` 中添加新的问候方法
4. **自定义逻辑**: 根据业务需求扩展问候逻辑

## 示例场景

- **用户注册**: 使用 `welcomeUser()` 发送个性化欢迎消息
- **客服系统**: 使用 `getFormalGreeting()` 进行正式问候
- **社交应用**: 使用 `getFriendlyGreeting()` 进行友好问候
- **国际化应用**: 根据用户语言偏好自动切换问候语
- **时间敏感应用**: 使用 `getTimeBasedGreeting()` 根据时间调整问候

## 技术特点

- 基于 Hyperf 翻译组件实现
- 支持依赖注入和协程
- 完整的类型声明和文档
- 遵循 PSR 标准
- 包含完整的单元测试
- 提供示例和文档

这个中文问候功能为 Hyperf 应用程序提供了完整的本地化问候解决方案，让应用程序更加友好和国际化。