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

namespace Hyperf\Translation\Example;

use Hyperf\Di\Annotation\Inject;
use Hyperf\HttpServer\Annotation\Controller;
use Hyperf\HttpServer\Annotation\GetMapping;
use Hyperf\HttpServer\Contract\RequestInterface;

/**
 * @Controller
 */
class GreetingController
{
    /**
     * @Inject
     * @var GreetingService
     */
    private $greetingService;

    /**
     * @GetMapping(path="/greeting/hello")
     */
    public function hello()
    {
        return [
            'message' => $this->greetingService->sayHello(),
            'type' => 'simple_hello'
        ];
    }

    /**
     * @GetMapping(path="/greeting/welcome")
     */
    public function welcome()
    {
        return [
            'message' => $this->greetingService->sayWelcome(),
            'type' => 'welcome'
        ];
    }

    /**
     * @GetMapping(path="/greeting/hello/{name}")
     */
    public function helloTo(string $name)
    {
        return [
            'message' => $this->greetingService->sayHelloTo($name),
            'type' => 'personalized_hello',
            'name' => $name
        ];
    }

    /**
     * @GetMapping(path="/greeting/welcome/{name}")
     */
    public function welcomeUser(string $name)
    {
        return [
            'message' => $this->greetingService->welcomeUser($name),
            'type' => 'personalized_welcome',
            'name' => $name
        ];
    }

    /**
     * @GetMapping(path="/greeting/time-based")
     */
    public function timeBasedGreeting()
    {
        return [
            'message' => $this->greetingService->getTimeBasedGreeting(),
            'type' => 'time_based_greeting',
            'current_time' => date('H:i:s')
        ];
    }

    /**
     * @GetMapping(path="/greeting/formal")
     */
    public function formalGreeting()
    {
        return [
            'message' => $this->greetingService->getFormalGreeting(),
            'type' => 'formal_greeting'
        ];
    }

    /**
     * @GetMapping(path="/greeting/informal")
     */
    public function informalGreeting()
    {
        return [
            'message' => $this->greetingService->getInformalGreeting(),
            'type' => 'informal_greeting'
        ];
    }

    /**
     * @GetMapping(path="/greeting/friendly")
     */
    public function friendlyGreeting()
    {
        return [
            'message' => $this->greetingService->getFriendlyGreeting(),
            'type' => 'friendly_greeting'
        ];
    }

    /**
     * @GetMapping(path="/greeting/meet/{name}")
     */
    public function niceToMeetYou(string $name = null)
    {
        return [
            'message' => $this->greetingService->sayNiceToMeetYou($name),
            'type' => 'nice_to_meet_you',
            'name' => $name
        ];
    }

    /**
     * @GetMapping(path="/greeting/how-are-you/{name}")
     */
    public function howAreYou(string $name = null)
    {
        return [
            'message' => $this->greetingService->askHowAreYou($name),
            'type' => 'how_are_you',
            'name' => $name
        ];
    }

    /**
     * @GetMapping(path="/greeting/all")
     */
    public function allGreetings()
    {
        return [
            'greetings' => $this->greetingService->getAllGreetings(),
            'type' => 'all_greetings'
        ];
    }

    /**
     * @GetMapping(path="/greeting/morning/{name}")
     */
    public function goodMorning(string $name = null)
    {
        $message = $name 
            ? $this->greetingService->sayHelloTo($name) . '！' . $this->greetingService->sayGoodMorning()
            : $this->greetingService->sayGoodMorning();
            
        return [
            'message' => $message,
            'type' => 'good_morning',
            'name' => $name
        ];
    }

    /**
     * @GetMapping(path="/greeting/afternoon/{name}")
     */
    public function goodAfternoon(string $name = null)
    {
        $message = $name 
            ? $this->greetingService->sayHelloTo($name) . '！' . $this->greetingService->sayGoodAfternoon()
            : $this->greetingService->sayGoodAfternoon();
            
        return [
            'message' => $message,
            'type' => 'good_afternoon',
            'name' => $name
        ];
    }

    /**
     * @GetMapping(path="/greeting/evening/{name}")
     */
    public function goodEvening(string $name = null)
    {
        $message = $name 
            ? $this->greetingService->sayHelloTo($name) . '！' . $this->greetingService->sayGoodEvening()
            : $this->greetingService->sayGoodEvening();
            
        return [
            'message' => $message,
            'type' => 'good_evening',
            'name' => $name
        ];
    }
}