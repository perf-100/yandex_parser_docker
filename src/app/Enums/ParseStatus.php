<?php

namespace App\Enums;

enum ParseStatus: string
{
    case IDLE = 'idle';
    case QUEUED = 'queued';
    case PARSING = 'parsing';
    case SUCCESS = 'success';
    case ERROR = 'error';

    public function label(): string
    {
        return match ($this) {
            self::IDLE => 'Не запускался',
            self::QUEUED => 'В очереди',
            self::PARSING => 'Парсинг',
            self::SUCCESS => 'Успешно',
            self::ERROR => 'Ошибка',
        };
    }
}