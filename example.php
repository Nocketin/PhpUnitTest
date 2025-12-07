<?php

require_once 'vendor/autoload.php';

use App\Calculator;

echo "=== Пример использования класса Calculator ===\n\n";

$calc = new Calculator();

echo "Выполняем операции:\n";
$result1 = $calc->add(5, 3);
echo "5 + 3 = $result1\n";

$result2 = $calc->add(2.5, 3.7);
echo "2.5 + 3.7 = $result2\n";

$result3 = $calc->add(-10, 5);
echo "-10 + 5 = $result3\n";

$result4 = $calc->add(0, 100);
echo "0 + 100 = $result4\n\n";

echo "История операций:\n";
$history = $calc->getHistory();
foreach ($history as $index => $record) {
    echo sprintf(
        "%d. %s(%s, %s) = %s [%s]\n",
        $index + 1,
        $record['operation'],
        $record['operand1'],
        $record['operand2'],
        $record['result'],
        $record['timestamp']
    );
}

echo "\nВсего операций: " . count($history) . "\n\n";

echo "Очищаем историю...\n";
$calc->clearHistory();
echo "Операций после очистки: " . count($calc->getHistory()) . "\n";

