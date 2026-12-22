--TEST--
An enum case read while its own value is evaluated keeps a single object
--FILE--
<?php
spl_autoload_register(function ($class) {
    eval('class Settings {
        const PREFIX = "app.";
        public static $default;
    }
    Settings::$default = Channel::Mail;');
});

enum Channel: string {
    case Mail = Settings::PREFIX . "mail";
}

$channel = Channel::Mail;
var_dump($channel === Settings::$default);
var_dump(Channel::from("app.mail") === Settings::$default);
var_dump(Channel::cases()[0] === $channel);
?>
--EXPECT--
bool(true)
bool(true)
bool(true)
