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

use Hyperf\Contract\TranslatorInterface;
use Hyperf\Di\Annotation\Inject;

/**
 * Greeting service example demonstrating Chinese and English greetings
 */
class GreetingService
{
    /**
     * @Inject
     * @var TranslatorInterface
     */
    private $translator;

    /**
     * Get a simple greeting in the current locale
     */
    public function sayHello(): string
    {
        return $this->translator->trans('greeting.hello');
    }

    /**
     * Get a welcome message in the current locale
     */
    public function sayWelcome(): string
    {
        return $this->translator->trans('greeting.welcome');
    }

    /**
     * Get a good morning message
     */
    public function sayGoodMorning(): string
    {
        return $this->translator->trans('greeting.good_morning');
    }

    /**
     * Get a good afternoon message
     */
    public function sayGoodAfternoon(): string
    {
        return $this->translator->trans('greeting.good_afternoon');
    }

    /**
     * Get a good evening message
     */
    public function sayGoodEvening(): string
    {
        return $this->translator->trans('greeting.good_evening');
    }

    /**
     * Get a goodbye message
     */
    public function sayGoodbye(): string
    {
        return $this->translator->trans('greeting.goodbye');
    }

    /**
     * Get a thank you message
     */
    public function sayThankYou(): string
    {
        return $this->translator->trans('greeting.thank_you');
    }

    /**
     * Get a time-based greeting in the current locale
     */
    public function getTimeBasedGreeting(): string
    {
        $hour = (int) date('H');
        
        if ($hour < 12) {
            return $this->translator->trans('greeting.good_morning');
        } elseif ($hour < 18) {
            return $this->translator->trans('greeting.good_afternoon');
        } else {
            return $this->translator->trans('greeting.good_evening');
        }
    }

    /**
     * Get a personalized greeting
     */
    public function sayHelloTo(string $name): string
    {
        return $this->translator->trans('greeting.hello_name', ['name' => $name]);
    }

    /**
     * Get a personalized welcome message
     */
    public function welcomeUser(string $name): string
    {
        return $this->translator->trans('greeting.welcome_name', ['name' => $name]);
    }

    /**
     * Get a formal greeting based on context
     */
    public function getFormalGreeting(): string
    {
        return $this->translator->trans('greeting.greetings.formal');
    }

    /**
     * Get an informal greeting
     */
    public function getInformalGreeting(): string
    {
        return $this->translator->trans('greeting.greetings.informal');
    }

    /**
     * Get a friendly greeting
     */
    public function getFriendlyGreeting(): string
    {
        return $this->translator->trans('greeting.greetings.friendly');
    }

    /**
     * Get a nice to meet you message
     */
    public function sayNiceToMeetYou(string $name = null): string
    {
        if ($name) {
            return $this->translator->trans('greeting.nice_to_meet_you_name', ['name' => $name]);
        }
        return $this->translator->trans('greeting.nice_to_meet_you');
    }

    /**
     * Get a how are you message
     */
    public function askHowAreYou(string $name = null): string
    {
        if ($name) {
            return $this->translator->trans('greeting.how_are_you_name', ['name' => $name]);
        }
        return $this->translator->trans('greeting.how_are_you');
    }

    /**
     * Get all available greetings as an array
     */
    public function getAllGreetings(): array
    {
        return [
            'hello' => $this->translator->trans('greeting.hello'),
            'welcome' => $this->translator->trans('greeting.welcome'),
            'good_morning' => $this->translator->trans('greeting.good_morning'),
            'good_afternoon' => $this->translator->trans('greeting.good_afternoon'),
            'good_evening' => $this->translator->trans('greeting.good_evening'),
            'goodbye' => $this->translator->trans('greeting.goodbye'),
            'thank_you' => $this->translator->trans('greeting.thank_you'),
            'nice_to_meet_you' => $this->translator->trans('greeting.nice_to_meet_you'),
            'how_are_you' => $this->translator->trans('greeting.how_are_you'),
        ];
    }
}