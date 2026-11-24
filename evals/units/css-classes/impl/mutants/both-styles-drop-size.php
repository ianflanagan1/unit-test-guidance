<?php

declare(strict_types=1);

namespace Evals\Units;

function cssClasses(bool $bold, bool $italic, Size $size): string
{
    if ($bold && $italic) {
        return 'bold italic';
    }

    $classes = [];
    if ($bold) {
        $classes[] = 'bold';
    }
    if ($italic) {
        $classes[] = 'italic';
    }
    $sizeClass = match ($size) {
        Size::Small => 'text-small',
        Size::Normal => null,
        Size::Large => 'text-large',
    };
    if ($sizeClass !== null) {
        $classes[] = $sizeClass;
    }

    return implode(' ', $classes);
}
