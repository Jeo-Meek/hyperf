<?php

declare(strict_types=1);
/**
 * This file is part of Hyperf.
 *
 * @link     https://www.hyperf.io
 * @document https://hyperf.wiki
 * @contact  group@hyperf.io
 * @license  https://github.com/hyperf/hyperf/blob/master/LICENSE
 */

require_once __DIR__ . '/../vendor/autoload.php';

use Hyperf\Config\Config;
use Hyperf\Contract\ConfigInterface;
use Hyperf\Contract\TranslatorInterface;
use Hyperf\Contract\TranslatorLoaderInterface;
use Hyperf\Di\Container;
use Hyperf\Translation\FileLoader;
use Hyperf\Translation\Translator;
use Hyperf\Translation\Example\GreetingService;
use Hyperf\Utils\ApplicationContext;

// 设置基础路径
if (!defined('BASE_PATH')) {
    define('BASE_PATH', __DIR__ . '/../');
}

// 创建容器
$container = new Container();
ApplicationContext::setContainer($container);

// 配置
$config = new Config([
    'translation' => [
        'locale' => 'zh_CN',
        'fallback_locale' => 'en',
        'path' => BASE_PATH . '/storage/languages',
    ]
]);

$container->set(ConfigInterface::class, $config);

// 创建文件加载器
$loader = new FileLoader($config, 'files');
$container->set(TranslatorLoaderInterface::class, $loader);

// 创建翻译器
$translator = new Translator($loader, 'zh_CN');
$container->set(TranslatorInterface::class, $translator);

// 创建问候服务
$greetingService = new GreetingService();

echo "=== 中文问候功能演示 ===\n\n";

// 基本问候
echo "基本问候:\n";
echo "Hello: " . $greetingService->sayHello() . "\n";
echo "Welcome: " . $greetingService->sayWelcome() . "\n";
echo "Goodbye: " . $greetingService->sayGoodbye() . "\n";
echo "Thank you: " . $greetingService->sayThankYou() . "\n\n";

// 时间问候
echo "时间段问候:\n";
echo "Good morning: " . $greetingService->sayGoodMorning() . "\n";
echo "Good afternoon: " . $greetingService->sayGoodAfternoon() . "\n";
echo "Good evening: " . $greetingService->sayGoodEvening() . "\n";
echo "Time-based greeting: " . $greetingService->getTimeBasedGreeting() . "\n\n";

// 个性化问候
echo "个性化问候:\n";
echo "Hello to 张三: " . $greetingService->sayHelloTo('张三') . "\n";
echo "Welcome to 李四: " . $greetingService->welcomeUser('李四') . "\n\n";

// 不同正式程度问候
echo "不同正式程度问候:\n";
echo "Formal: " . $greetingService->getFormalGreeting() . "\n";
echo "Informal: " . $greetingService->getInformalGreeting() . "\n";
echo "Friendly: " . $greetingService->getFriendlyGreeting() . "\n\n";

// 社交问候
echo "社交问候:\n";
echo "Nice to meet you: " . $greetingService->sayNiceToMeetYou() . "\n";
echo "Nice to meet you 王五: " . $greetingService->sayNiceToMeetYou('王五') . "\n";
echo "How are you: " . $greetingService->askHowAreYou() . "\n";
echo "How are you 赵六: " . $greetingService->askHowAreYou('赵六') . "\n\n";

// 切换到英文演示
echo "=== 英文问候功能演示 ===\n\n";
$translator->setLocale('en');

echo "基本问候:\n";
echo "Hello: " . $greetingService->sayHello() . "\n";
echo "Welcome: " . $greetingService->sayWelcome() . "\n";
echo "Goodbye: " . $greetingService->sayGoodbye() . "\n";
echo "Thank you: " . $greetingService->sayThankYou() . "\n\n";

echo "个性化问候:\n";
echo "Hello to John: " . $greetingService->sayHelloTo('John') . "\n";
echo "Welcome to Jane: " . $greetingService->welcomeUser('Jane') . "\n\n";

echo "不同正式程度问候:\n";
echo "Formal: " . $greetingService->getFormalGreeting() . "\n";
echo "Informal: " . $greetingService->getInformalGreeting() . "\n";
echo "Friendly: " . $greetingService->getFriendlyGreeting() . "\n\n";

echo "=== 演示完成 ===\n";