<?php

namespace onix\telegram\tests\unit;

use Codeception\Test\Unit;
use onix\telegram\ApiSpec;
use onix\telegram\Request;
use onix\telegram\entities\Entity;

class ApiCompatibilityTest extends Unit
{
    /**
     * @return array<string, array<string, mixed>>
     */
    private function loadManifests(): array
    {
        $manifests = [];
        $files = glob(__DIR__ . '/../_data/api-spec/v*.php');
        self::assertNotFalse($files);
        sort($files);

        foreach ($files as $file) {
            $data = require $file;
            self::assertIsArray($data, "Manifest {$file} must return an array");
            $manifests[basename($file, '.php')] = $data;
        }

        return $manifests;
    }

    public function testManifestsAreWellFormed(): void
    {
        $manifests = $this->loadManifests();
        self::assertArrayHasKey('v7.0', $manifests);

        foreach ($manifests as $name => $manifest) {
            self::assertArrayHasKey('version', $manifest, $name);
            self::assertIsBool($manifest['completed'] ?? null, $name);

            foreach (['actions', 'entities', 'updates'] as $key) {
                self::assertIsArray($manifest[$key] ?? null, "{$name}: missing array '{$key}'");
                self::assertSame(
                    array_values(array_unique($manifest[$key])),
                    $manifest[$key],
                    "{$name}: duplicates in '{$key}'"
                );
            }
        }
    }

    public function testCompletedSnapshotsAreImplemented(): void
    {
        $doc = (new \ReflectionClass(Request::class))->getDocComment();
        self::assertNotFalse($doc);

        foreach ($this->loadManifests() as $name => $manifest) {
            if ($manifest['completed'] !== true) {
                continue;
            }

            foreach ($manifest['actions'] as $action) {
                self::assertContains(
                    $action,
                    ApiSpec::ACTIONS,
                    "{$name}: action {$action} is missing from ApiSpec::ACTIONS"
                );
                $documented = preg_match(
                    '/@method\s+(?:static\s+)?ServerResponse\s+' . preg_quote($action, '/') . '\s*\(/',
                    $doc
                ) === 1;
                self::assertTrue($documented, "{$name}: action {$action} is not documented in Request");
            }

            foreach ($manifest['entities'] as $class) {
                self::assertTrue(class_exists($class), "{$name}: entity {$class} not found");
                self::assertTrue(is_subclass_of($class, Entity::class), "{$name}: {$class} is not an Entity");
            }
        }
    }
}
