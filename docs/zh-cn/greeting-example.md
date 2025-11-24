# 中文问候功能示例

这个示例展示了如何在 Hyperf 框架中使用翻译组件来实现中文和英文问候功能。

## 功能特性

- 支持中文和英文问候语
- 支持个性化问候（带姓名）
- 支持不同时间段问候（早上好、下午好、晚上好）
- 支持不同正式程度的问候语
- 支持社交问候语（很高兴认识你、你好吗？）

## 使用方法

### 1. 基本问候

```php
use Hyperf\Translation\Example\GreetingService;

// 通过依赖注入获取 GreetingService
$greetingService = $container->get(GreetingService::class);

// 基本问候
echo $greetingService->sayHello();        // 输出: 你好
echo $greetingService->sayWelcome();      // 输出: 欢迎
echo $greetingService->sayGoodbye();      // 输出: 再见
echo $greetingService->sayThankYou();     // 输出: 谢谢
```

### 2. 时间段问候

```php
// 根据当前时间自动选择问候语
echo $greetingService->getTimeBasedGreeting(); // 根据当前时间输出: 早上好/下午好/晚上好

// 直接指定时间段问候
echo $greetingService->sayGoodMorning();    // 输出: 早上好
echo $greetingService->sayGoodAfternoon();  // 输出: 下午好
echo $greetingService->sayGoodEvening();    // 输出: 晚上好
```

### 3. 个性化问候

```php
// 带姓名的问候
echo $greetingService->sayHelloTo('张三');        // 输出: 你好，张三
echo $greetingService->welcomeUser('李四');       // 输出: 欢迎，李四
echo $greetingService->sayNiceToMeetYou('王五');  // 输出: 很高兴认识你，王五
echo $greetingService->askHowAreYou('赵六');      // 输出: 赵六，你好吗？
```

### 4. 不同正式程度的问候

```php
// 正式问候
echo $greetingService->getFormalGreeting();     // 输出: 您好

// 非正式问候
echo $greetingService->getInformalGreeting();   // 输出: 你好

// 友好问候
echo $greetingService->getFriendlyGreeting();   // 输出: 嗨！
```

### 5. 社交问候

```php
// 认识问候
echo $greetingService->sayNiceToMeetYou();              // 输出: 很高兴认识你
echo $greetingService->sayNiceToMeetYou('小明');        // 输出: 很高兴认识你，小明

// 询问状态
echo $greetingService->askHowAreYou();                  // 输出: 你好吗？
echo $greetingService->askHowAreYou('小红');            // 输出: 小红，你好吗？
```

### 6. 获取所有问候语

```php
// 获取所有可用的问候语
$allGreetings = $greetingService->getAllGreetings();
print_r($allGreetings);
```

## 配置

确保在 `config/autoload/translation.php` 中正确配置了翻译组件：

```php
<?php
return [
    'locale' => 'zh_CN',                    // 默认语言
    'fallback_locale' => 'en',               // 回退语言
    'path' => BASE_PATH . '/storage/languages', // 语言文件路径
];
```

## 语言文件位置

语言文件位于以下位置：

- 中文: `storage/languages/zh_CN/greeting.php`
- 英文: `storage/languages/en/greeting.php`

## 在控制器中使用示例

```php
<?php
declare(strict_types=1);

namespace App\Controller;

use Hyperf\Di\Annotation\Inject;
use Hyperf\Translation\Example\GreetingService;

class GreetingController
{
    /**
     * @Inject
     * @var GreetingService
     */
    private $greetingService;

    public function hello()
    {
        return $this->greetingService->sayHello();
    }

    public function welcome(string $name)
    {
        return $this->greetingService->welcomeUser($name);
    }

    public function timeBasedGreeting()
    {
        return $this->greetingService->getTimeBasedGreeting();
    }
}
```

## 测试

运行测试以验证功能：

```bash
php bin/hyperf.php unit-test src/translation/tests/GreetingServiceTest.php
```

## 扩展

你可以轻松扩展问候功能：

1. 在语言文件中添加新的问候语
2. 在 `GreetingService` 中添加新的方法
3. 根据需要支持更多语言

这个中文问候功能为 Hyperf 应用程序提供了完整的本地化问候解决方案，让应用程序更加友好和国际化。