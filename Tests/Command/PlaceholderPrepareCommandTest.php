<?php

namespace BernhardWebstudio\PlaceholderBundle\Tests\Command;

use Symfony\Component\Console\Tester\CommandTester;
use Symfony\Bundle\FrameworkBundle\Console\Application;
use Symfony\Bundle\FrameworkBundle\Test\KernelTestCase;
use BernhardWebstudio\PlaceholderBundle\Tests\AppKernel;
use BernhardWebstudio\PlaceholderBundle\Commands\PlaceholderPrepareCommand;

class PlaceholderPrepareCommandTest extends KernelTestCase
{
    protected $application;

    public function setUp(): void {
        static::$kernel = static::createKernel();
        static::$kernel->boot();
        $this->application = new Application(static::$kernel);
        $localContainer = static::$kernel->getContainer();
        $provider = $localContainer->get("bewe_placeholder.provider");
        $prepareCommand = new PlaceholderPrepareCommand($provider);
        if (method_exists($this->application, 'addCommand')) {
            $this->application->addCommand($prepareCommand);
        } else {
            $this->application->add($prepareCommand);
        }
    }

    public function testExecute()
    {
        $command = $this->application->find('bewe:placeholder:prepare');
        $commandTester = new CommandTester($command);
        $commandTester->execute(array(
            'command' => $command->getName(),
            // pass options to the helper
            '--dry' => 'true',
        ));

        // the output of the command in the console
        $output = $commandTester->getDisplay();
        $this->assertStringContainsString('Dry run', $output);
    }
}
