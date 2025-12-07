<?php

namespace App;

class Calculator
{
    private array $history = [];

    public function add($a, $b)
    {
        $result = $a + $b;
        
        $this->history[] = [
            'operation' => 'add',
            'operand1' => $a,
            'operand2' => $b,
            'result' => $result,
            'timestamp' => date('Y-m-d H:i:s')
        ];
        
        return $result;
    }

    public function getHistory(): array
    {
        return $this->history;
    }

    public function clearHistory(): void
    {
        $this->history = [];
    }

    public function getHistoryCount(): int
    {
        return count($this->history);
    }
}
