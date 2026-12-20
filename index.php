<?php
declare(strict_types=1);

spl_autoload_register(function (string $class): void {
    $file = __DIR__ . '/src/' . $class . '.php';
    if (is_file($file)) {
        require_once $file;
    }
});

function out(string $text): void
{
    echo $text . PHP_EOL;
}

function section(string $title): void
{
    echo PHP_EOL . "=== $title ===" . PHP_EOL;
}


section('1. Resizable / Square');
$square = new Square(3);
out("Side: {$square->getSide()}, Area: {$square->getArea()}");
$square->resize(2);
out("After resize(2) -> Side: {$square->getSide()}, Area: {$square->getArea()}");
try {
    $square->resize(0);
} catch (InvalidArgumentException $e) {
    out('Error: ' . $e->getMessage());
}


section('2. Vehicle');
$car = new Vehicle('Toyota', 'Corolla', 2020);
out($car->getDetails());
try {
    new Vehicle('Old', 'Wagon', 1800);
} catch (InvalidArgumentException $e) {
    out('Error: ' . $e->getMessage());
}


section('3. BankAccount');
$account = new BankAccount('ACC-1001', 500);
$account->deposit(250);
$account->withdraw(100);
out("Balance: {$account->getBalance()}");
foreach ([fn() => $account->deposit(-5), fn() => $account->withdraw(10000)] as $action) {
    try {
        $action();
    } catch (Exception $e) {
        out(get_class($e) . ': ' . $e->getMessage());
    }
}


section('4. Library System');
$items = [
    new Book(1, 'Clean Code', 2008, 'Robert C. Martin', 464),
    new DVD(2, 'Inception', 2010, 148, 1),
];
foreach ($items as $item) {
    out($item->getInfo());
}


section('5. File');
$files = [new File('a.txt', 120.5), new File('b.png', 800), new File('c.pdf', 79.5)];
out('Total size: ' . File::getTotalSize($files) . ' KB');


section('6. Validation');
$yn = fn(bool $b): string => $b ? 'valid' : 'invalid';
out('test@example.com: ' . $yn(Validation::isValidEmail('test@example.com')));
out('not-an-email: '     . $yn(Validation::isValidEmail('not-an-email')));
out('Passw0rd!: '        . $yn(Validation::isValidPassword('Passw0rd!')));
out('weak: '             . $yn(Validation::isValidPassword('weak')));
out('+201234567890: '    . $yn(Validation::isValidPhone('+201234567890')));
out('Ahmed Ali: '        . $yn(Validation::isValidName('Ahmed Ali')));
out('https://php.net: '  . $yn(Validation::isValidUrl('https://php.net')));


section('7. Shapes');
$shapes = [new Triangle(10, 5), new Rectangle(4, 6)];
foreach ($shapes as $shape) {
    out(get_class($shape) . ' area: ' . $shape->calculateArea());
}
