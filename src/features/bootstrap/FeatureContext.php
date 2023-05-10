<?php

use Behat\Behat\Context\Context;
use Behat\Behat\Hook\Scope\AfterStepScope;
use Behat\Behat\Hook\Scope\BeforeScenarioScope;
use Behat\MinkExtension\Context\MinkContext;
use Behat\Gherkin\Node\PyStringNode;
use Behat\Gherkin\Node\TableNode;
use Behat\Behat\Tester\Exception\PendingException;
use PHPUnit\Framework\Assert;

class FeatureContext extends MinkContext implements Context {
    public function __construct() {

    }
    
    /**
     * @BeforeScenario
     */
    public function setUp(BeforeScenarioScope $scope) {

    }

    /**
     * @AfterStep
     */
    public function takeScreenshotAfterFailedStep(AfterStepScope $scope) {
        if ($scope->getTestResult()->isPassed()) {
            return;
        }

        $filename = 'screenshots/' . date('YmdHis') . '.png';
        $this->saveScreenshot($filename, '/tmp');
    }
}