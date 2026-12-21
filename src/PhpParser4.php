<?php
declare(strict_types = 1);

namespace Gettext\Scanner;

use PhpParser\ErrorHandler;
use PhpParser\Lexer;
use PhpParser\Parser;

/**
 * Wraps a nikic/php-parser 4 parser to give access to the tokens of the last
 * parsed code, like the parser of nikic/php-parser 5 does with getTokens().
 *
 * @internal
 */
class PhpParser4 implements Parser
{
    /** @var Parser */
    private $parser;

    /** @var Lexer */
    private $lexer;

    public function __construct(Parser $parser, Lexer $lexer)
    {
        $this->parser = $parser;
        $this->lexer = $lexer;
    }

    public function parse(string $code, ?ErrorHandler $errorHandler = null): ?array
    {
        return $this->parser->parse($code, $errorHandler);
    }

    /**
     * Returns the tokens of the last parsed code, in the format of token_get_all().
     */
    public function getTokens(): array
    {
        return $this->lexer->getTokens();
    }
}
