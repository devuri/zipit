<?php

/*
 * This file is part of the WPframework package.
 *
 * (c) Uriel Wilson
 *
 * The full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Urisoft;

use Symfony\Component\Console\Style\SymfonyStyle;

trait ExclusionTrait
{
    private bool $includeMarkdown = false;

    /** @var array<string, true> Markdown files skipped by default, keyed by path. */
    private array $skippedMarkdown = [];

    private function resolveExcludes(string $baseDir, array $excludes): array
    {
        // Filter out false values from realpath() calls on non-existent exclude paths.
        return array_values(array_filter(
            array_map(fn ($file) => realpath($baseDir . DIRECTORY_SEPARATOR . $file), $excludes)
        ));
    }

    /**
     * Matches the excluded path itself or anything beneath it, but not siblings sharing its prefix.
     */
    private function isExcluded(string $filePath, array $excludes): bool
    {
        foreach ($excludes as $exclude) {
            if ($filePath === $exclude || 0 === strpos($filePath, rtrim($exclude, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Decides whether a file found while scanning a directory is skipped as markdown.
     */
    private function skipMarkdown(string $filePath): bool
    {
        $name = basename($filePath);

        if ($this->includeMarkdown
            || ! preg_match('/\.(md|markdown)\z/i', $name)
            || preg_match('/\A(licen[sc]e|copying|notice)[._-]/i', $name)
        ) {
            return false;
        }

        $this->skippedMarkdown[$filePath] = true;

        return true;
    }

    private function reportSkippedMarkdown(SymfonyStyle $io, string $baseDir, array $files): void
    {
        // Files that are also listed by name were still added, so they do not count as skipped.
        $skipped = $this->skippedMarkdown;
        foreach ($files as $source => $dest) {
            unset($skipped[(string) realpath($baseDir . DIRECTORY_SEPARATOR . (\is_int($source) ? $dest : $source))]);
        }

        if ($skipped) {
            $io->note(sprintf(
                "Skipped %d markdown file(s). Use --include-markdown or set 'includeMarkdown' => true to keep them.",
                \count($skipped)
            ));
        }
    }
}
