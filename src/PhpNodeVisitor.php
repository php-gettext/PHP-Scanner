<?php
declare(strict_types = 1);

namespace Gettext\Scanner;

use PhpParser\Comment;
use PhpParser\Node;
use PhpParser\Node\Expr;
use PhpParser\Node\Expr\FuncCall;
use PhpParser\Node\Expr\MethodCall;
use PhpParser\Node\Identifier;
use PhpParser\Node\Name;
use PhpParser\NodeVisitor;

class PhpNodeVisitor implements NodeVisitor
{
    /** @var array|null */
    protected $validFunctions;

    /** @var string */
    protected $filename;

    /** @var ParsedFunction[] */
    protected $functions = [];

    /** @var Node[] */
    protected $bufferComments = [];

    /** @var array Arguments of scanned calls still being traversed */
    private $scannedArguments = [];

    /** @var array Tokens of the parsed code, as [id, text, line, position] */
    protected $tokens = [];

    public function __construct(string $filename, ?array $validFunctions = null)
    {
        $this->filename = $filename;
        $this->validFunctions = $validFunctions;
    }

    /**
     * Sets the tokens of the parsed code, used to find comments that
     * nikic/php-parser does not assign to any node.
     *
     * @param array $tokens The tokens returned by Parser::getTokens() (nikic/php-parser 5)
     *                      or Lexer::getTokens() (nikic/php-parser 4)
     */
    public function setTokens(array $tokens): void
    {
        $this->tokens = [];
        $line = 1;
        $position = 0;

        foreach ($tokens as $token) {
            // nikic/php-parser 5
            if (is_object($token)) {
                $this->tokens[] = [$token->id, $token->text, $token->line, $token->pos];
                continue;
            }

            // nikic/php-parser 4, in the format of token_get_all()
            [$id, $text] = is_array($token) ? $token : [null, $token];
            $this->tokens[] = [$id, $text, $line, $position];
            $line += substr_count($text, "\n");
            $position += strlen($text);
        }
    }

    public function beforeTraverse(array $nodes)
    {
        return null;
    }

    public function enterNode(Node $node)
    {
        switch ($node->getType()) {
            case 'Expr_MethodCall':
            case 'Expr_FuncCall':
            case 'Expr_StaticCall':
                $name = static::getName($node);

                if ($name && ($this->validFunctions === null || in_array($name, $this->validFunctions))) {
                    $this->functions[] = $this->createFunction($node);
                } elseif ($this->getNodeComments($node)) {
                    $this->bufferComments[] = $node;
                }
                break;

            case 'Stmt_Expression':
            case 'Stmt_Echo':
            case 'Stmt_Return':
            case 'Expr_Print':
            case 'Expr_Assign':
                $this->bufferComments[] = $node;
                break;
            default:
                // Comments in front of a function call belong to the outermost node starting there,
                // e.g. the argument or array item the function call is the value of.
                if ($node->getComments()) {
                    $this->bufferComments[] = $node;
                }
                break;
        }

        return null;
    }

    public function leaveNode(Node $node)
    {
        if ($node instanceof Node\Arg && isset($this->scannedArguments[spl_object_id($node)])) {
            // createFunction already read this argument's comments. Keep them
            // available to nested calls, but not to the next argument or call.
            $this->bufferComments = [];
            unset($this->scannedArguments[spl_object_id($node)]);
        }

        return null;
    }

    public function afterTraverse(array $nodes)
    {
        return null;
    }

    public function getFunctions(): array
    {
        return $this->functions;
    }

    /**
     * @param FuncCall|MethodCall $node
     */
    protected function createFunction(Expr $node): ParsedFunction
    {
        $function = new ParsedFunction(
            static::getName($node),
            $this->filename,
            $node->getStartLine(),
            $node->getEndLine()
        );

        // nikic/php-parser 4 assigns a comment to every node starting after it, not only to the outermost one.
        $seen = [];
        $addComments = function (Node $commentedNode, ?int $endLine = null) use ($function, &$seen): void {
            foreach ($this->getNodeComments($commentedNode) as $comment) {
                if ($endLine !== null && $comment->getEndLine() !== $endLine) {
                    continue;
                }

                $position = $comment->getStartFilePos();

                if (!isset($seen[$position])) {
                    $seen[$position] = true;
                    $function->addComment(static::getComment($comment));
                }
            }
        };

        $addComments($node);

        foreach ($this->bufferComments as $bufferComment) {
            if ($bufferComment->getStartLine() === $node->getStartLine()) {
                $addComments($bufferComment);
            } else {
                // Comments on the line before, e.g. in its own PHP block in a template.
                $addComments($bufferComment, $node->getStartLine() - 1);
            }
        }

        $this->bufferComments = [];

        foreach ($node->args as $argument) {
            $value = $argument->value;

            $this->scannedArguments[spl_object_id($argument)] = true;
            $addComments($argument);

            $function->addArgument(static::getValue($value));
        }

        return $function;
    }

    /**
     * Returns the comments in front of a node.
     *
     * nikic/php-parser only assigns a comment to a node if nothing but whitespace
     * separates them, so a comment in front of a ternary operator is lost:
     *
     *     $text = $count
     *         // translators: %d: Number of items.
     *         ? sprintf(_n('%d item', '%d items', $count), $count)
     *         // translators: Shown when there are no items.
     *         : __('No items');
     *
     * Those comments are found walking back the tokens from the start of the node.
     *
     * @return Comment[]
     */
    protected function getNodeComments(Node $node): array
    {
        $comments = $node->getComments();
        $position = $node->getStartTokenPos();

        if ($position < 0 || !isset($this->tokens[$position])) {
            return $comments;
        }

        $skipped = false;

        for ($i = $position - 1; $i >= 0; --$i) {
            [$id, $text, $line, $filePosition] = $this->tokens[$i];

            if ($id === T_WHITESPACE) {
                continue;
            }

            if (in_array($text, ['?', ':', '??'], true)) {
                $skipped = true;
                continue;
            }

            if ($id !== T_COMMENT && $id !== T_DOC_COMMENT) {
                break;
            }

            // Comments without operators in between are already assigned to the node.
            if ($skipped) {
                $class = $id === T_DOC_COMMENT ? Comment\Doc::class : Comment::class;
                $comments[] = new $class(
                    $text,
                    $line,
                    $filePosition,
                    $i,
                    $line + substr_count($text, "\n"),
                    $filePosition + strlen($text) - 1,
                    $i
                );
            }
        }

        usort($comments, function (Comment $a, Comment $b): int {
            return $a->getStartFilePos() <=> $b->getStartFilePos();
        });

        return $comments;
    }

    protected static function getComment(Comment $comment): string
    {
        $text = $comment->getReformattedText();

        $lines = array_map(function ($line) {
            $line = ltrim($line, "#*/ \t");
            $line = rtrim($line, "#*/ \t");
            return trim($line);
        }, explode("\n", $text));

        return trim(implode("\n", $lines));
    }

    protected static function getName(Node $node): ?string
    {
        $name = $node->name;

        if ($name instanceof Name) {
            return $name->getLast();
        }

        if ($name instanceof Identifier) {
            return (string) $name;
        }

        return null;
    }

    protected static function getValue(Expr $value)
    {
        $type = $value->getType();

        switch ($type) {
            case 'Scalar_String':
            case 'Scalar_Int':
            case 'Scalar_Float':
            // nikic/php-parser 4
            case 'Scalar_LNumber':
            case 'Scalar_DNumber':
                return $value->value;
            case 'Expr_BinaryOp_Concat':
                $values = [];
                foreach ($value->getSubNodeNames() as $name) {
                    $values[] = static::getValue($value->$name);
                }
                return implode('', $values);
            case 'Expr_Array':
                $arr = [];

                foreach ($value->items as $item) {
                    $value = static::getValue($item->value);

                    if ($item->key === null) {
                        $arr[] = $value;
                    } else {
                        $key = static::getValue($item->key);
                        $arr[$key] = $value;
                    }
                }

                return $arr;
        }
    }
}
