<?php

declare(strict_types=1);
require_once 'tests/data/MockNode.php';

use PHPHtmlParser\Dom\Node\MockNode as Node;
use PHPUnit\Framework\TestCase;

class NodeAddChildOrderTest extends TestCase
{
    /**
     * Appending many children to one parent must preserve insertion order.
     * addChild() used to rebuild the whole child list (array_splice/
     * array_combine) on every call, which is O(n) per append and O(n^2) to
     * add n children; appending is now O(1), so this also guards against that
     * regression returning.
     */
    public function testAppendingManyChildrenPreservesOrder()
    {
        $parent = new Node();
        $children = [];
        for ($i = 0; $i < 1000; ++$i) {
            $child = new Node();
            $parent->addChild($child);
            $children[] = $child;
        }

        $expected = [];
        foreach ($children as $child) {
            $expected[] = $child->id();
        }

        $actual = [];
        foreach ($parent->getChildren() as $node) {
            $actual[] = $node->id();
        }

        $this->assertSame($expected, $actual);
        $this->assertSame($children[0]->id(), $parent->firstChild()->id());
        $this->assertSame($children[999]->id(), $parent->lastChild()->id());
        $this->assertSame($children[1]->id(), $parent->nextChild($children[0]->id())->id());
    }

    /**
     * Inserting at a specific position (addChild() with a $before id, as used
     * by insertBefore()) must still place the child correctly.
     */
    public function testInsertBeforePreservesOrder()
    {
        $parent = new Node();
        $first = new Node();
        $last = new Node();
        $middle = new Node();

        $parent->addChild($first);
        $parent->addChild($last);
        $parent->insertBefore($middle, $last->id());

        $actual = [];
        foreach ($parent->getChildren() as $node) {
            $actual[] = $node->id();
        }

        $this->assertSame([$first->id(), $middle->id(), $last->id()], $actual);
    }
}
