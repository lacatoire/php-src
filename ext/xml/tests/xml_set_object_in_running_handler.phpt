--TEST--
xml_set_object() called from a handler keeps the running object alive
--EXTENSIONS--
xml
--INI--
error_reporting=E_ALL & ~E_DEPRECATED
--FILE--
<?php

class Handler
{
    public function __construct(public string $tag)
    {
    }

    public function onStart($parser, $name, $attrs)
    {
        xml_set_object($parser, new Handler('second'));
        $other = new Handler('other');
        var_dump($this === $other, $this->tag);
    }

    public function onEnd($parser, $name)
    {
    }

    public function __destruct()
    {
        echo "destroyed {$this->tag}\n";
    }
}

$parser = xml_parser_create();
xml_set_object($parser, new Handler('first'));
xml_set_element_handler($parser, 'onStart', 'onEnd');
xml_parse($parser, '<a/>', true);
echo "parsed\n";

?>
--EXPECT--
bool(false)
string(5) "first"
destroyed other
destroyed first
parsed
destroyed second
