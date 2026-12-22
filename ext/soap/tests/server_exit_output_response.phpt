--TEST--
SoapServer::handle(): the output of exit() is kept (response)
--EXTENSIONS--
soap
--FILE--
<?php
class ExitInResponse {
    public function test() {
        return new SoapVar(new class {
            public function __toString(): string { exit("response\n"); }
        }, XSD_STRING);
    }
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

handle('ExitInResponse');
?>
--EXPECT--
response
