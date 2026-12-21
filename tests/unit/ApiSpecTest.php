<?php

namespace onix\telegram\tests\unit;

use Codeception\Test\Unit;
use onix\telegram\ApiSpec;
use onix\telegram\Request;

class ApiSpecTest extends Unit
{
    public function testAllActionsAreDocumentedOrImplemented(): void
    {
        $doc = (new \ReflectionClass(Request::class))->getDocComment();
        $this->assertNotFalse($doc);

        foreach (ApiSpec::ACTIONS as $action) {
            $method_exists = method_exists(Request::class, $action);
            $documented = preg_match('/@method\s+(?:static\s+)?ServerResponse\s+' . preg_quote($action, '/') . '\s*\(/', $doc) === 1;

            $this->assertTrue($method_exists || $documented, "Action {$action} is neither implemented nor documented in Request");
        }
    }

    public function testDocumentedMethodsAreValidActions(): void
    {
        $doc = (new \ReflectionClass(Request::class))->getDocComment();
        $this->assertNotFalse($doc);

        preg_match_all('/@method\s+(?:static\s+)?ServerResponse\s+(\w+)\s*\(/', $doc, $m);

        foreach ($m[1] as $name) {
            $this->assertContains($name, ApiSpec::ACTIONS, "Documented method {$name} is not in ApiSpec::ACTIONS");
        }
    }

    public function testInputFileFieldsBelongToActions(): void
    {
        foreach (array_keys(ApiSpec::INPUT_FILE_FIELDS) as $action) {
            $this->assertTrue(ApiSpec::isValidAction($action), "Input file fields action {$action} is not in ApiSpec::ACTIONS");
        }
    }

    public function testDummyAndLimitedListsOnlyContainValidActions(): void
    {
        foreach (ApiSpec::ACTIONS_NEED_DUMMY_PARAM as $action) {
            $this->assertContains($action, ApiSpec::ACTIONS, "Dummy param action {$action} is not in ApiSpec::ACTIONS");
        }

        foreach (ApiSpec::LIMITED_METHODS as $action) {
            $this->assertContains($action, ApiSpec::ACTIONS, "Limited method {$action} is not in ApiSpec::ACTIONS");
        }
    }
}
