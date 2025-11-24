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

namespace HyperfTest\Translation;

use Hyperf\Config\Config;
use Hyperf\Contract\ConfigInterface;
use Hyperf\Contract\TranslatorLoaderInterface;
use Hyperf\Di\Container;
use Hyperf\Translation\Example\GreetingService;
use Hyperf\Translation\FileLoader;
use Hyperf\Translation\Translator;
use Hyperf\Utils\ApplicationContext;
use Hyperf\Utils\FileSystem;
use Mockery;
use PHPUnit\Framework\TestCase;

/**
 * @internal
 * @coversNothing
 */
class GreetingServiceTest extends TestCase
{
    protected function tearDown(): void
    {
        Mockery::close();
    }

    public function testChineseGreetings()
    {
        $greetingService = $this->createGreetingService('zh_CN');
        
        // Test basic greetings
        $this->assertEquals('你好', $greetingService->sayHello());
        $this->assertEquals('欢迎', $greetingService->sayWelcome());
        $this->assertEquals('早上好', $greetingService->sayGoodMorning());
        $this->assertEquals('下午好', $greetingService->sayGoodAfternoon());
        $this->assertEquals('晚上好', $greetingService->sayGoodEvening());
        $this->assertEquals('再见', $greetingService->sayGoodbye());
        $this->assertEquals('谢谢', $greetingService->sayThankYou());
        
        // Test personalized greetings
        $this->assertEquals('你好，张三', $greetingService->sayHelloTo('张三'));
        $this->assertEquals('欢迎，李四', $greetingService->welcomeUser('李四'));
        
        // Test different greeting styles
        $this->assertEquals('您好', $greetingService->getFormalGreeting());
        $this->assertEquals('你好', $greetingService->getInformalGreeting());
        $this->assertEquals('嗨！', $greetingService->getFriendlyGreeting());
        
        // Test social greetings
        $this->assertEquals('很高兴认识你', $greetingService->sayNiceToMeetYou());
        $this->assertEquals('很高兴认识你，王五', $greetingService->sayNiceToMeetYou('王五'));
        $this->assertEquals('你好吗？', $greetingService->askHowAreYou());
        $this->assertEquals('赵六，你好吗？', $greetingService->askHowAreYou('赵六'));
    }

    public function testEnglishGreetings()
    {
        $greetingService = $this->createGreetingService('en');
        
        // Test basic greetings
        $this->assertEquals('Hello', $greetingService->sayHello());
        $this->assertEquals('Welcome', $greetingService->sayWelcome());
        $this->assertEquals('Good morning', $greetingService->sayGoodMorning());
        $this->assertEquals('Good afternoon', $greetingService->sayGoodAfternoon());
        $this->assertEquals('Good evening', $greetingService->sayGoodEvening());
        $this->assertEquals('Goodbye', $greetingService->sayGoodbye());
        $this->assertEquals('Thank you', $greetingService->sayThankYou());
        
        // Test personalized greetings
        $this->assertEquals('Hello, John', $greetingService->sayHelloTo('John'));
        $this->assertEquals('Welcome, Jane', $greetingService->welcomeUser('Jane'));
        
        // Test different greeting styles
        $this->assertEquals('Hello', $greetingService->getFormalGreeting());
        $this->assertEquals('Hi', $greetingService->getInformalGreeting());
        $this->assertEquals('Hey!', $greetingService->getFriendlyGreeting());
        
        // Test social greetings
        $this->assertEquals('Nice to meet you', $greetingService->sayNiceToMeetYou());
        $this->assertEquals('Nice to meet you, Bob', $greetingService->sayNiceToMeetYou('Bob'));
        $this->assertEquals('How are you?', $greetingService->askHowAreYou());
        $this->assertEquals('Alice, how are you?', $greetingService->askHowAreYou('Alice'));
    }

    public function testGetAllGreetings()
    {
        $greetingService = $this->createGreetingService('zh_CN');
        $greetings = $greetingService->getAllGreetings();
        
        $this->assertIsArray($greetings);
        $this->assertArrayHasKey('hello', $greetings);
        $this->assertArrayHasKey('welcome', $greetings);
        $this->assertArrayHasKey('good_morning', $greetings);
        $this->assertArrayHasKey('good_afternoon', $greetings);
        $this->assertArrayHasKey('good_evening', $greetings);
        $this->assertArrayHasKey('goodbye', $greetings);
        $this->assertArrayHasKey('thank_you', $greetings);
        $this->assertArrayHasKey('nice_to_meet_you', $greetings);
        $this->assertArrayHasKey('how_are_you', $greetings);
        
        $this->assertEquals('你好', $greetings['hello']);
        $this->assertEquals('欢迎', $greetings['welcome']);
        $this->assertEquals('早上好', $greetings['good_morning']);
    }

    private function createGreetingService(string $locale): GreetingService
    {
        $container = Mockery::mock(Container::class);
        ApplicationContext::setContainer($container);
        
        // Mock config
        $config = new Config([
            'translation' => [
                'locale' => $locale,
                'fallback_locale' => 'en',
                'path' => BASE_PATH . '/storage/languages',
            ]
        ]);
        $container->shouldReceive('get')->with(ConfigInterface::class)->andReturn($config);
        
        // Create real file loader
        $loader = new FileLoader($config, 'files');
        $container->shouldReceive('get')->with(TranslatorLoaderInterface::class)->andReturn($loader);
        
        // Create translator
        $translator = new Translator($loader, $locale);
        $container->shouldReceive('get')->with(\Hyperf\Contract\TranslatorInterface::class)->andReturn($translator);
        
        return new GreetingService();
    }
}