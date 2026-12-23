<?php

declare(strict_types=1);

namespace FeedIo\Rule;

use FeedIo\Feed\ItemInterface;
use FeedIo\Feed\NodeInterface;
use FeedIo\RuleAbstract;

class Author extends RuleAbstract
{
    public const NODE_NAME = 'author';

    /**
     * Sets the accurate $item property according to the DomElement content
     *
     * @param  NodeInterface $node
     * @param  \DOMElement   $element
     */
    public function setProperty(NodeInterface $node, \DOMElement $element): void
    {
        if ($node instanceof ItemInterface) {
            $author = $node->newAuthor();
            $value = trim($element->nodeValue);

            if (preg_match('/^([^\s()]+@[^\s()]+)\s*\(([^()]*)\)$/', $value, $matches)) {
                $author->setEmail(trim($matches[1]));
                $author->setName(trim($matches[2]));
            } elseif (preg_match('/^[^\s()]+@[^\s()]+$/', $value)) {
                $author->setEmail($value);
            } else {
                $author->setName($value);
            }

            $node->addAuthor($author);
        }
    }

    /**
     * Tells if the node contains the expected value
     *
     * @param NodeInterface $node
     * @return bool
     */
    protected function hasValue(NodeInterface $node): bool
    {
        if (! $node instanceof ItemInterface) {
            return false;
        }

        foreach ($node->getAuthors() as $author) {
            return true;
        }

        return false;
    }

    /**
     * Creates and adds the element(s) to the docuement's rootElement
     *
     * @param \DomDocument $document
     * @param \DOMElement $rootElement
     * @param NodeInterface $node
     */
    protected function addElement(\DomDocument $document, \DOMElement $rootElement, NodeInterface $node): void
    {
        $author = null;
        foreach ($node->getAuthors() as $currentAuthor) {
            $author = $currentAuthor;
        }

        if ($author !== null) {
            $email = $author->getEmail();
            $name = $author->getName();

            if ($email !== null && $email !== '' && $name !== null && $name !== '') {
                $value = $email.' ('.$name.')';
            } elseif ($email !== null && $email !== '') {
                $value = $email;
            } else {
                $value = $name;
            }

            $rootElement->appendChild($document->createElement($this->getNodeName(), $value));
        }
    }
}
