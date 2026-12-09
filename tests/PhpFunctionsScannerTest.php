<?php

namespace Gettext\Tests;

use Gettext\Scanner\PhpFunctionsScanner;
use PhpParser\Parser;
use PHPUnit\Framework\TestCase;

class PhpFunctionsScannerTest extends TestCase
{
    public function testScanOnEmptyCode()
    {
        $scanner = new PhpFunctionsScanner();
        $file = __DIR__.'/assets/functions.php';
        $functions = $scanner->scan('', $file);

        $this->assertSame([], $functions);
    }

    public function testPhpFunctionsExtractor()
    {
        $scanner = new PhpFunctionsScanner();
        $file = __DIR__.'/assets/functions.php';
        $code = file_get_contents($file);
        $functions = $scanner->scan($code, $file);

        $this->assertCount(14, $functions);

        //fn1
        $function = array_shift($functions);
        $this->assertSame('fn1', $function->getName());
        $this->assertSame(3, $function->countArguments());
        $this->assertSame(['arg1', 'arg2', 3], $function->getArguments());
        $this->assertSame(4, $function->getLine());
        $this->assertSame(4, $function->getLastLine());
        $this->assertSame($file, $function->getFilename());
        $this->assertCount(1, $function->getComments());

        $comments = $function->getComments();
        $this->assertSame('This comment is related with the first function', array_shift($comments));

        //fn2
        $function = array_shift($functions);
        $this->assertSame('fn2', $function->getName());
        $this->assertSame(1, $function->countArguments());
        $this->assertSame(5, $function->getLine());
        $this->assertSame(5, $function->getLastLine());
        $this->assertSame($file, $function->getFilename());
        $this->assertCount(0, $function->getComments());

        //fn3
        $function = array_shift($functions);
        $this->assertSame('fn3', $function->getName());
        $this->assertSame(3, $function->countArguments());
        $this->assertSame([null, 'arg5', null], $function->getArguments());
        $this->assertSame(6, $function->getLine());
        $this->assertSame(6, $function->getLastLine());
        $this->assertSame($file, $function->getFilename());
        $this->assertCount(0, $function->getComments());

        //fn4
        $function = array_shift($functions);
        $this->assertSame('fn4', $function->getName());
        $this->assertSame(1, $function->countArguments());
        $this->assertSame(['arg4'], $function->getArguments());
        $this->assertSame(6, $function->getLine());
        $this->assertSame(6, $function->getLastLine());
        $this->assertSame($file, $function->getFilename());
        $this->assertCount(0, $function->getComments());

        //fn5
        $function = array_shift($functions);
        $this->assertSame('fn5', $function->getName());
        $this->assertSame(2, $function->countArguments());
        $this->assertSame([6, 7.5], $function->getArguments());
        $this->assertSame(6, $function->getLine());
        $this->assertSame(6, $function->getLastLine());
        $this->assertSame($file, $function->getFilename());
        $this->assertCount(0, $function->getComments());

        //fn6
        $function = array_shift($functions);
        $this->assertSame('fn6', $function->getName());
        $this->assertSame(1, $function->countArguments());
        $this->assertSame([['arr']], $function->getArguments());
        $this->assertSame(7, $function->getLine());
        $this->assertSame(7, $function->getLastLine());
        $this->assertSame($file, $function->getFilename());
        $this->assertCount(0, $function->getComments());

        //fn7
        $function = array_shift($functions);
        $this->assertSame('fn7', $function->getName());
        $this->assertSame(1, $function->countArguments());
        $this->assertSame([null], $function->getArguments());
        $this->assertSame(8, $function->getLine());
        $this->assertSame(8, $function->getLastLine());
        $this->assertSame($file, $function->getFilename());
        $this->assertCount(0, $function->getComments());

        //fn9
        $function = array_shift($functions);
        $this->assertSame('fn9', $function->getName());
        $this->assertSame(1, $function->countArguments());
        $this->assertSame([null], $function->getArguments());
        $this->assertSame(11, $function->getLine());
        $this->assertSame(11, $function->getLastLine());
        $this->assertSame($file, $function->getFilename());
        $this->assertCount(2, $function->getComments());

        $comments = $function->getComments();
        $this->assertSame('fn_8();', array_shift($comments));
        $this->assertSame('ALLOW: This is a comment to fn9', array_shift($comments));

        //fn10
        $function = array_shift($functions);
        $this->assertSame('fn10', $function->getName());
        $this->assertSame(0, $function->countArguments());
        $this->assertSame(13, $function->getLine());
        $this->assertSame(13, $function->getLastLine());
        $this->assertSame($file, $function->getFilename());
        $this->assertCount(1, $function->getComments());

        $comments = $function->getComments();
        $this->assertSame('Comment to fn10', array_shift($comments));

        //fn11
        $function = array_shift($functions);
        $this->assertSame('fn11', $function->getName());
        $this->assertSame(2, $function->countArguments());
        $this->assertSame(['arg9', 'arg10'], $function->getArguments());
        $this->assertSame(16, $function->getLine());
        $this->assertSame(16, $function->getLastLine());
        $this->assertSame($file, $function->getFilename());
        $this->assertCount(2, $function->getComments());

        $comments = $function->getComments();
        $this->assertSame('Related comment 1', array_shift($comments));
        $this->assertSame('ALLOW: Related comment 2', array_shift($comments));

        //fn12
        $function = array_shift($functions);
        $this->assertSame('fn12', $function->getName());
        $this->assertSame(2, $function->countArguments());
        $this->assertSame(['arg11', 'arg12'], $function->getArguments());
        $this->assertSame(22, $function->getLine());
        $this->assertSame(28, $function->getLastLine());
        $this->assertSame($file, $function->getFilename());
        $this->assertCount(3, $function->getComments());

        $comments = $function->getComments();
        $this->assertSame("Related comment\nnumber one", array_shift($comments));
        $this->assertSame('Related comment 2', array_shift($comments));
        $this->assertSame('ALLOW: Related comment 3', array_shift($comments));

        //fn13
        $function = array_shift($functions);
        $this->assertSame('fn13', $function->getName());
        $this->assertSame(3, $function->countArguments());
        $this->assertSame([
            'Translatable string',
            '',
            ['context' => 'Context string', 'foo'],
        ], $function->getArguments());
        $this->assertSame(30, $function->getLine());
        $this->assertSame(30, $function->getLastLine());
        $this->assertSame($file, $function->getFilename());
        $this->assertCount(1, $function->getComments());
        $comments = $function->getComments();
        $this->assertSame('Related comment 5', array_shift($comments));

        //fn14
        $function = array_shift($functions);
        $this->assertSame('fn14', $function->getName());
        $this->assertSame(1, $function->countArguments());
        $this->assertSame(['Translatable string'], $function->getArguments());
        $this->assertSame(32, $function->getLine());
        $this->assertSame(32, $function->getLastLine());
        $this->assertSame($file, $function->getFilename());
        $this->assertCount(0, $function->getComments());

        //fn15
        $function = array_shift($functions);
        $this->assertSame('fn15', $function->getName());
        $this->assertSame(1, $function->countArguments());
        $this->assertSame(['Translatable long string'], $function->getArguments());
        $this->assertSame(33, $function->getLine());
        $this->assertSame(34, $function->getLastLine());
        $this->assertSame($file, $function->getFilename());
        $this->assertCount(0, $function->getComments());
    }

    public function testCommentsOfWrappingNodes()
    {
        $code = <<<'PHP'
<?php
printf(
    /* translators: %s: Name */
    __('Hello %s'),
    $name
);

$labels = [
    // translators: Label
    'label' => __('Label'),
    'other' => __('Other'),
];

echo '<p>' .
    /* translators: Concatenated */
    __('Concatenated') . '</p>';
?>
<?php /* translators: Previous block */ ?>
<p><?php _e('Template'); ?></p>

<?php /* translators: Too far away */ ?>

<p><?php _e('No comment'); ?></p>
PHP;

        $scanner = new PhpFunctionsScanner(['__', '_e']);
        $comments = [];

        foreach ($scanner->scan($code, 'file.php') as $function) {
            $comments[$function->getArguments()[0]] = $function->getComments();
        }

        $this->assertSame(
            [
                'Hello %s' => ['translators: %s: Name'],
                'Label' => ['translators: Label'],
                'Other' => [],
                'Concatenated' => ['translators: Concatenated'],
                'Template' => ['translators: Previous block'],
                'No comment' => [],
            ],
            $comments
        );
    }

    public function testCommentsInTernaryOperators()
    {
        if (!method_exists(Parser::class, 'getTokens')) {
            $this->markTestSkipped('Requires nikic/php-parser 5');
        }

        $code = <<<'PHP'
<?php
$a = $x
    /* translators: %s: Site name */
    ? sprintf(__('First %s'), $name)
    /* translators: %s: Blog name */
    : sprintf(__('Second %s'), $name);

$b = $count /* translators: %d: Number of items */ ? sprintf(_n('%d item', '%d items', $count), $count) : __('No items');

$c = $x ? __('Yes') /* translators: Negative answer */ : __('No');

$d = $value
    // translators: Fallback
    ?? __('Fallback');
PHP;

        $scanner = new PhpFunctionsScanner(['__', '_n']);
        $comments = [];

        foreach ($scanner->scan($code, 'file.php') as $function) {
            $comments[$function->getArguments()[0]] = $function->getComments();
        }

        $this->assertSame(
            [
                'First %s' => ['translators: %s: Site name'],
                'Second %s' => ['translators: %s: Blog name'],
                '%d item' => ['translators: %d: Number of items'],
                'No items' => [],
                'Yes' => [],
                'No' => ['translators: Negative answer'],
                'Fallback' => ['translators: Fallback'],
            ],
            $comments
        );
    }
}
