<?php

namespace App\Support;

use Illuminate\Contracts\Database\Query\Builder as BuilderContract;

/**
 * Word-by-word search: "filter oli wix wl" finds "Filter Oli WL7200" with brand "WIX".
 * Every typed word must appear in at least one of the columns, in any order.
 */
final class WordSearch
{
    private const MAX_WORDS = 8;

    /**
     * @return list<string>
     */
    public static function words(?string $term): array
    {
        $words = preg_split('/\s+/u', trim((string) $term), -1, PREG_SPLIT_NO_EMPTY) ?: [];

        return array_slice(array_values(array_unique(array_map(mb_strtolower(...), $words))), 0, self::MAX_WORDS);
    }

    /**
     * @template TBuilder of BuilderContract
     *
     * @param  TBuilder  $query
     * @param  list<string>  $columns
     * @return TBuilder
     */
    public static function apply(BuilderContract $query, ?string $term, array $columns): BuilderContract
    {
        foreach (self::words($term) as $word) {
            $pattern = '%'.self::escapeLike($word).'%';
            $query->where(function ($where) use ($columns, $pattern): void {
                foreach ($columns as $column) {
                    $where->orWhere($column, 'like', $pattern);
                }
            });
        }

        return $query;
    }

    /**
     * Typed % and _ are searched for literally instead of acting as wildcards.
     */
    private static function escapeLike(string $value): string
    {
        return str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $value);
    }
}
