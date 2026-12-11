--TEST--
clone() with updated readonly properties works on a lazy proxy
--FILE--
<?php
final class User {
    public function __construct(public readonly int $id = 1) {}
    public function withId(int $id): static {
        return clone($this, ['id' => $id]);
    }
}

$reflector = new ReflectionClass(User::class);
$proxy = $reflector->newLazyProxy(fn() => new User());
$copy = $proxy->withId(2);
var_dump($copy->id, $proxy->id);

$ghost = $reflector->newLazyGhost(fn(User $user) => $user->__construct());
var_dump($ghost->withId(3)->id);
?>
--EXPECT--
int(2)
int(1)
int(3)
