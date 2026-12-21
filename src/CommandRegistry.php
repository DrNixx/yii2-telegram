<?php

namespace onix\telegram;

use onix\telegram\commands\AdminCommand;
use onix\telegram\commands\CallbackQueryHandler;
use onix\telegram\commands\Command;
use onix\telegram\commands\system\CallbackqueryCommand;
use onix\telegram\entities\Update;
use yii\base\InvalidConfigException;

/**
 * Class CommandRegistry
 *
 * Holds the list of commands namespaces, cached command classes and command objects.
 */
class CommandRegistry
{
    private Telegram $_telegram;

    /**
     * @var array<string, array<string, class-string<Command>>>
     */
    private array $_namespacesClasses = [];

    private ?string $_namespacesKey = null;

    /**
     * @var array<string, Command>
     */
    private array $_commands = [];

    /**
     * @var array<string, array<string, mixed>>
     */
    private array $_commandsConfig = [];

    private bool $_loaded = false;

    /**
     * Update the command objects were built for. Command objects (and the admin filter)
     * depend on the current update, so they are rebuilt whenever it changes.
     */
    private ?Update $_loadedUpdate = null;

    public function __construct(Telegram $telegram)
    {
        $this->_telegram = $telegram;
    }

    /**
     * @return string[]
     */
    public function getNamespaces(): array
    {
        return $this->_telegram->commandsNamespaces;
    }

    public function addNamespace(string $ns, bool $before = true): void
    {
        if (!in_array($ns, $this->_telegram->commandsNamespaces, true)) {
            if ($before) {
                array_unshift($this->_telegram->commandsNamespaces, $ns);
            } else {
                $this->_telegram->commandsNamespaces[] = $ns;
            }
            $this->reset();
        }
    }

    /**
     * @return array<string, Command>
     */
    public function getCommandsList(): array
    {
        if (!$this->isLoadedForCurrentUpdate()) {
            $this->loadCommands();
        }

        return $this->_commands;
    }

    public function getCommandObject(string $command): ?Command
    {
        if (!$this->isLoadedForCurrentUpdate()) {
            $this->loadCommands();
        }

        return $this->_commands[$command] ?? null;
    }

    /**
     * @param array<string, mixed> $config
     */
    public function setCommandConfig(string $command, array $config): void
    {
        $this->_commandsConfig[$command] = $config;
        $this->_commands = [];
        $this->_loaded = false;
    }

    /**
     * @return array<string, mixed>
     */
    public function getCommandConfig(string $command): array
    {
        return $this->_commandsConfig[$command] ?? [];
    }

    public function clearCommandsConfig(): void
    {
        $this->_commandsConfig = [];
        $this->_commands = [];
        $this->_loaded = false;
    }

    public function reset(): void
    {
        $this->_namespacesClasses = [];
        $this->_namespacesKey = null;
        $this->_commands = [];
        $this->_loaded = false;
    }

    private function isLoadedForCurrentUpdate(): bool
    {
        return $this->_loaded && $this->_loadedUpdate === $this->_telegram->getCurrentUpdate();
    }

    private function loadCommands(): void
    {
        $namespaces = $this->_telegram->commandsNamespaces;
        $key = serialize($namespaces);

        if ($this->_namespacesKey !== $key) {
            $this->_namespacesClasses = [];
            $this->_namespacesKey = $key;
            $this->_commands = [];
        }

        foreach ($namespaces as $ns) {
            if (!isset($this->_namespacesClasses[$ns])) {
                $classes = [];
                $commandPath = $this->getCommandPath($ns);

                if (is_dir($commandPath)) {
                    $iterator = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($commandPath, \FilesystemIterator::KEY_AS_PATHNAME));
                    $iterator = new \RegexIterator($iterator, '/.*Command\.php$/', \RegexIterator::GET_MATCH);
                    foreach ($iterator as $matches) {
                        $file = $matches[0];
                        if (!is_string($file)) {
                            continue;
                        }

                        $relativePath = str_replace($commandPath, '', $file);
                        $class = strtr($relativePath, [
                            '/' => '\\',
                            '.php' => '',
                        ]);

                        $commandClass = $this->validateCommandClass($ns . $class);
                        if ($commandClass !== null) {
                            $commandName = mb_strtolower($this->sanitizeCommand(substr(basename($file), 0, -11)));
                            $classes[$commandName] = $commandClass;
                        }
                    }
                }

                $this->_namespacesClasses[$ns] = $classes;
            }
        }

        $commandClasses = [];
        foreach ($namespaces as $ns) {
            $commandClasses = array_merge($commandClasses, $this->_namespacesClasses[$ns] ?? []);
        }

        $this->_commands = [];
        $update = $this->_telegram->getCurrentUpdate();
        $isAdmin = null;

        foreach ($commandClasses as $commandName => $commandClass) {
            if (is_subclass_of($commandClass, AdminCommand::class)) {
                $isAdmin ??= $this->_telegram->isAdmin();
                if (!$isAdmin) {
                    continue;
                }
            }

            try {
                $command = \Yii::createObject(['class' => $commandClass, 'telegram' => $this->_telegram, 'update' => $update]);
                $this->_commands[$commandName] = $command;
                \Yii::debug(['add command', $commandClass], 'telegram');
            } catch (InvalidConfigException) {
            }
        }

        if (isset($this->_commands['callbackquery'])) {
            /** @var CallbackqueryCommand $callbackQueryCommand */
            $callbackQueryCommand = $this->_commands['callbackquery'];

            foreach ($this->_commands as $name => $command) {
                if ($command instanceof CallbackQueryHandler) {
                    $callbackQueryCommand->addCallbackHandler($name, $command);
                }
            }
        }

        $this->_loaded = true;
        $this->_loadedUpdate = $update;
    }

    /**
     * @return class-string<Command>|null
     */
    private function validateCommandClass(string $commandClass): ?string
    {
        if (is_subclass_of($commandClass, Command::class)) {
            $class = new \ReflectionClass($commandClass);

            if (!$class->isAbstract()) {
                return $commandClass;
            }
        }

        return null;
    }

    private function getCommandPath(string $namespace): string
    {
        return \Yii::getAlias('@' . str_replace('\\', '/', $namespace));
    }

    private function sanitizeCommand(string $command): string
    {
        return str_replace(' ', '', $this->ucwordsUnicode(str_replace('_', ' ', $command)));
    }

    private function ucwordsUnicode(string $str, string $encoding = 'UTF-8'): string
    {
        return mb_convert_case($str, MB_CASE_TITLE, $encoding);
    }
}
