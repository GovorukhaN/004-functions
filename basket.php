<?php

declare(strict_types=1);

const OPERATION_EXIT = 0;
const OPERATION_ADD = 1;
const OPERATION_DELETE = 2;
const OPERATION_PRINT = 3;

$operations = [
    OPERATION_EXIT => OPERATION_EXIT . '. Завершить программу.',
    OPERATION_ADD => OPERATION_ADD . '. Добавить товар в список покупок.',
    OPERATION_DELETE => OPERATION_DELETE . '. Удалить товар из списка покупок.',
    OPERATION_PRINT => OPERATION_PRINT . '. Отобразить список покупок.',
];

$items = [];

/**
 * Чтение ввода с использованием readline() для поддержки кириллицы
 */
function readInput(string $prompt = ''): string
{
    if ($prompt !== '') {
        echo $prompt;
    }
    
    // Используем readline() как в прошлом задании
    $input = readline();
    
    // Если readline() недоступна, используем fgets() как запасной вариант
    if ($input === false || $input === null) {
        $input = fgets(STDIN);
        if ($input === false) {
            return '';
        }
        $input = rtrim($input, "\r\n");
    }
    
    return trim($input);
}

/**
 * Отображает список покупок и запрашивает операцию
 */
function showListAndGetOperation(array $items, array $operations): int
{
    system('cls');
    
    if (!empty($items)) {
        echo 'Ваш список покупок: ' . PHP_EOL;
        foreach ($items as $index => $item) {
            echo ($index + 1) . '. ' . $item . PHP_EOL;
        }
    } else {
        echo 'Ваш список покупок пуст.' . PHP_EOL;
    }

    echo PHP_EOL . 'Выберите операцию для выполнения: ' . PHP_EOL;
    echo implode(PHP_EOL, $operations) . PHP_EOL . '> ';
    
    $input = readInput();
    return (int)$input;
}

/**
 * Добавляет товар в список покупок
 */
function addItem(array &$items): void
{
    $itemName = readInput("Введите название товара для добавления в список:\n> ");
    
    if ($itemName !== '') {
        $items[] = $itemName;
        echo "Товар '$itemName' добавлен в список." . PHP_EOL;
    } else {
        echo "Нельзя добавить пустой товар." . PHP_EOL;
    }
}

/**
 * Удаляет товар из списка покупок
 */
function deleteItem(array &$items): void
{
    if (empty($items)) {
        echo 'Список покупок пуст. Нечего удалять.' . PHP_EOL;
        return;
    }

    echo 'Текущий список покупок:' . PHP_EOL;
    foreach ($items as $index => $item) {
        echo ($index + 1) . '. ' . $item . PHP_EOL;
    }
    echo PHP_EOL;

    $itemName = readInput('Введите название товара для удаления из списка:' . PHP_EOL . '> ');

    if (in_array($itemName, $items, true)) {
        $removedCount = 0;
        while (($key = array_search($itemName, $items, true)) !== false) {
            unset($items[$key]);
            $removedCount++;
        }
        $items = array_values($items);
        echo "Удалено $removedCount товар(ов) с названием '$itemName'." . PHP_EOL;
    } else {
        echo "Товар '$itemName' не найден в списке." . PHP_EOL;
    }
}

/**
 * Отображает список покупок
 */
function printList(array $items): void
{
    echo 'Ваш список покупок: ' . PHP_EOL;
    if (empty($items)) {
        echo '(пусто)' . PHP_EOL;
    } else {
        foreach ($items as $index => $item) {
            echo ($index + 1) . '. ' . $item . PHP_EOL;
        }
    }
    echo 'Всего ' . count($items) . ' позиций.' . PHP_EOL;
    echo 'Нажмите enter для продолжения';
    readInput();
}

do {
    do {
        $operationNumber = showListAndGetOperation($items, $operations);

        if (!array_key_exists($operationNumber, $operations)) {
            system('cls');
            echo '!!! Неизвестный номер операции, повторите попытку.' . PHP_EOL;
        }
    } while (!array_key_exists($operationNumber, $operations));

    echo 'Выбрана операция: ' . $operations[$operationNumber] . PHP_EOL;

    switch ($operationNumber) {
        case OPERATION_ADD:
            addItem($items);
            break;

        case OPERATION_DELETE:
            deleteItem($items);
            break;

        case OPERATION_PRINT:
            printList($items);
            break;
    }

    echo "\n ----- \n";
} while ($operationNumber > 0);

echo 'Программа завершена' . PHP_EOL;