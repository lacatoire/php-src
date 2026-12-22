--TEST--
The backtrace of a fatal error is complete after a closure of an anonymous class
--INI--
fatal_error_backtraces=1
display_errors=1
log_errors=1
error_log={PWD}/fatal_error_backtrace_anonymous_class_closure.log
--FILE--
<?php
register_shutdown_function(function () {
    echo "\nLog:\n", file_get_contents(ini_get('error_log'));
});
$job = new class {
    function run() {
        array_map(function ($id) {
            eval('class self {}');
        }, [1]);
    }
};
$job->run();
?>
--CLEAN--
<?php
@unlink(__DIR__ . '/fatal_error_backtrace_anonymous_class_closure.log');
?>
--EXPECTF--
Fatal error: Cannot use "self" as a class name as it is reserved in %s(8) : eval()'d code on line 1
Stack trace:
#0 [internal function]: class@anonymous->{closure:class@anonymous%0%s::run():7}(1)
#1 %s(7): array_map(Object(Closure), Array)
#2 %s(12): class@anonymous->run()
#3 {main}

Log:
[%s] PHP Fatal error:  Cannot use "self" as a class name as it is reserved in %s(8) : eval()'d code on line 1
Stack trace:
#0 [internal function]: class@anonymous->{closure:class@anonymous%s::run():7}(1)
#1 %s(7): array_map(Object(Closure), Array)
#2 %s(12): class@anonymous->run()
#3 {main}
