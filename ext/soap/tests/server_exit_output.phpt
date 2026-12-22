--TEST--
SoapServer::handle(): the output of exit() is kept (constructor and header)
--EXTENSIONS--
soap
--FILE--
<?php
class ExitInConstructor {
    public function __construct() { exit("constructor\n"); }
    public function test() {}
}

class ExitInHeader {
    public function header() { exit("header\n"); }
    public function test() {}
}

function handle(string $class) {
    $request = <<<'XML'
    <Envelope xmlns="http://schemas.xmlsoap.org/soap/envelope/">
    <Header><header xmlns="urn:t"/></Header><Body><test xmlns="urn:t"/></Body></Envelope>
    XML;
    $server = new SoapServer(null, ['uri' => 'urn:t']);
    $server->setClass($class);
    $server->handle($request);
}

register_shutdown_function(handle(...), 'ExitInHeader');
handle('ExitInConstructor');
?>
--EXPECT--
constructor
header
