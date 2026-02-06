<?php
// app/Enums/WpPostStatus.php
namespace App\Enums;

enum WpPostStatus: string
{
    case Draft = 'draft';
    case Publish = 'publish';
    case Future = 'future';   // scheduled
    case Pending = 'pending';
    case Private = 'private';
    case Trash = 'trash';
    case AutoDraft = 'auto-draft';
    case Inherit = 'inherit';

    public static function knownValues(): array
    {
        return array_map(fn($c) => $c->value, self::cases());
    }
}
