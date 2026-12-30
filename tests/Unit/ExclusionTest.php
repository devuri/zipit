<?php

/*
 * This file is part of the ZipIt-CLI package.
 *
 * The full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Urisoft\Tests\Unit;

use FilesystemIterator;
use PHPUnit\Framework\TestCase;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use Symfony\Component\Console\Tester\CommandTester;
use Symfony\Component\Filesystem\Filesystem;
use Urisoft\CopyItCommand;
use Urisoft\ZipItCommand;
use ZipArchive;

/**
 * @internal
 *
 * @coversNothing
 */
class ExclusionTest extends TestCase
{
    private const KEPT = ['src/COPYING.markdown', 'src/LICENSE.md', 'src/app.php', 'src/notice.md', 'src/page.mdx'];
    private const SKIPPED = ['src/GUIDE.MD', 'src/README.md', 'src/deep/notes.Markdown'];

    private string $dir;
    private string $display = '';

    protected function setUp(): void
    {
        $this->dir = realpath(sys_get_temp_dir()) . '/zipit' . bin2hex(random_bytes(6));
        $this->write(...self::KEPT, ...self::SKIPPED);
    }

    protected function tearDown(): void
    {
        (new Filesystem())->remove($this->dir);
    }

    public static function commands(): array
    {
        return ['zipit' => ['zipit'], 'copy' => ['copy']];
    }

    /**
     * @dataProvider commands
     */
    public function test_markdown_is_skipped_by_default(string $command): void
    {
        $this->assertSame(self::KEPT, $this->build($command, ['files' => ['src']]));
        $this->assertStringContainsString('Skipped 3 markdown file(s)', $this->display);
    }

    /**
     * @dataProvider commands
     */
    public function test_config_and_flag_keep_markdown(string $command): void
    {
        $all = array_merge(self::KEPT, self::SKIPPED);
        sort($all);

        $this->assertSame($all, $this->build($command, ['files' => ['src'], 'includeMarkdown' => true]));
        $this->assertStringNotContainsString('Skipped', $this->display);
        $this->assertSame($all, $this->build($command, ['files' => ['src']], ['--include-markdown' => true]));
    }

    /**
     * @dataProvider commands
     */
    public function test_listed_files_are_kept_and_not_counted_as_skipped(string $command): void
    {
        $files = $this->build($command, ['files' => ['src', 'src/README.md', 'src/GUIDE.MD' => 'guide.md']]);

        $this->assertContains('src/README.md', $files);
        $this->assertContains('guide.md', $files);
        $this->assertStringContainsString('Skipped 1 markdown file(s)', $this->display);
    }

    /**
     * @dataProvider commands
     */
    public function test_exclude_always_wins(string $command): void
    {
        $files = $this->build($command, [
            'files'           => ['src', 'src/README.md'],
            'exclude'         => ['src/README.md', 'src/LICENSE.md'],
            'includeMarkdown' => true,
        ]);

        $this->assertNotContains('src/README.md', $files);
        $this->assertNotContains('src/LICENSE.md', $files);
        $this->assertContains('src/GUIDE.MD', $files);
    }

    /**
     * @dataProvider commands
     */
    public function test_exclude_does_not_match_siblings_sharing_a_prefix(string $command): void
    {
        $this->write('lib/docs/a.php', 'lib/docs/sub/b.php', 'lib/docs-api/c.php', 'lib/docs.php');

        $this->assertSame(
            ['lib/docs-api/c.php', 'lib/docs.php'],
            $this->build($command, ['files' => ['lib'], 'exclude' => ['lib/docs/']])
        );
    }

    /**
     * @dataProvider commands
     */
    public function test_directory_named_like_markdown_is_still_scanned(string $command): void
    {
        $this->write('lib/site.md/index.php');

        $this->assertSame(['lib/site.md/index.php'], $this->build($command, ['files' => ['lib']]));
        $this->assertStringNotContainsString('Skipped', $this->display);
    }

    private function write(string ...$paths): void
    {
        foreach ($paths as $path) {
            (new Filesystem())->dumpFile($this->dir . '/' . $path, 'x');
        }
    }

    /**
     * Runs a command and returns the sorted relative paths of the files it produced.
     */
    private function build(string $command, array $config, array $input = []): array
    {
        $config += ['baseDir' => $this->dir, 'outputDir' => $this->dir . '/out', 'outputFile' => 'build.zip'];
        $path = $this->dir . "/$command" . bin2hex(random_bytes(4)) . '/.zipit-conf.php';
        (new Filesystem())->dumpFile($path, '<?php return ' . var_export($config, true) . ';');

        $tester = new CommandTester('copy' === $command ? new CopyItCommand() : new ZipItCommand());
        $status = $tester->execute(['config' => $path] + $input);
        $this->display = preg_replace('/\s+/', ' ', $tester->getDisplay());
        $this->assertSame(0, $status, $this->display);

        $files = [];
        if ('copy' === $command) {
            $out = $this->dir . '/out/build';
            foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($out, FilesystemIterator::SKIP_DOTS)) as $file) {
                $files[] = substr($file->getPathname(), \strlen($out) + 1);
            }
        } else {
            $zip = new ZipArchive();
            $this->assertTrue($zip->open($this->dir . '/out/build.zip'));
            for ($i = 0; $i < $zip->numFiles; $i++) {
                $files[] = $zip->getNameIndex($i);
            }
            $zip->close();
        }
        sort($files);

        return $files;
    }
}
