--TEST--
ReflectionConstant::__toString() with a constant that holds an object
--FILE--
<?php
enum Suit { case Hearts; }

class Text {
    public function __toString(): string {
        return 'text';
    }
}

const SUIT = Suit::Hearts;
const CLOSURE = strlen(...);
const TEXT = new Text();

foreach (['SUIT', 'CLOSURE', 'TEXT'] as $name) {
    echo new ReflectionConstant($name);
}
?>
--EXPECT--
Constant [ Suit SUIT ] { Object }
Constant [ Closure CLOSURE ] { Object }
Constant [ Text TEXT ] { Object }
