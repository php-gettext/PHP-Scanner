<?php
declare(strict_types = 1);

namespace Gettext\Scanner;

use PhpParser\Lexer\Emulative;
use PhpParser\NodeTraverser;
use PhpParser\Parser;
use PhpParser\Parser\Php7;
use PhpParser\ParserFactory;

class PhpFunctionsScanner implements FunctionsScannerInterface
{
    /** @var Parser */
    protected $parser;

    /** @var array|null */
    protected $validFunctions;

    public function __construct(?array $validFunctions = null, ?Parser $parser = null)
    {
        $this->validFunctions = $validFunctions;
        $this->parser = $parser ?: static::createParser();
    }

    protected static function createParser(): Parser
    {
        // nikic/php-parser 5
        if (method_exists(Parser::class, 'getTokens')) {
            return (new ParserFactory())->createForNewestSupportedVersion();
        }

        // nikic/php-parser 4: the same parser as ParserFactory::createForNewestSupportedVersion(),
        // but keeping the lexer to get the tokens
        $lexer = new Emulative([
            'usedAttributes' => [
                'comments', 'startLine', 'endLine', 'startTokenPos', 'endTokenPos', 'startFilePos', 'endFilePos',
            ],
        ]);

        return new PhpParser4(new Php7($lexer), $lexer);
    }

    public function scan(string $code, string $filename): array
    {
        $ast = $this->parser->parse($code);

        if (empty($ast)) {
            return [];
        }

        $visitor = $this->createNodeVisitor($filename);

        // nikic/php-parser 5, or nikic/php-parser 4 with the parser created by createParser()
        if (method_exists($this->parser, 'getTokens')) {
            $visitor->setTokens($this->parser->getTokens());
        }

        $traverser = new NodeTraverser();
        $traverser->addVisitor($visitor);
        $traverser->traverse($ast);

        return $visitor->getFunctions();
    }

    protected function createNodeVisitor(string $filename): PhpNodeVisitor
    {
        return new PhpNodeVisitor($filename, $this->validFunctions);
    }
}
