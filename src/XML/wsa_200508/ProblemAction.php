<?php

declare(strict_types=1);

namespace SimpleSAML\WebServices\Addressing\XML\wsa_200508;

use Dom;
use SimpleSAML\WebServices\Addressing\Assert\Assert;
use SimpleSAML\XML\SchemaValidatableElementInterface;
use SimpleSAML\XML\SchemaValidatableElementTrait;
use SimpleSAML\XMLSchema\Exception\InvalidDOMElementException;
use SimpleSAML\XMLSchema\Exception\TooManyElementsException;

use function array_last;

/**
 * A ProblemAction
 *
 * @package simplesamlphp/xml-ws-addressing
 */
final class ProblemAction extends AbstractProblemActionType implements SchemaValidatableElementInterface
{
    use SchemaValidatableElementTrait;


    /**
     * Convert XML into a class instance
     *
     * @param \Dom\Element $xml The XML element we should load
     *
     * @throws \SimpleSAML\XMLSchema\Exception\InvalidDOMElementException
     *   If the qualified name of the supplied element is wrong
     */
    public static function fromXML(Dom\Element $xml): static
    {
        Assert::same($xml->localName, static::getLocalName(), InvalidDOMElementException::class);
        Assert::same($xml->namespaceURI, static::NS, InvalidDOMElementException::class);

        $action = Action::getChildrenOfClass($xml);
        Assert::maxCount(
            $action,
            1,
            'No more than one Action element allowed in <wsa:ProblemAction>.',
            TooManyElementsException::class,
        );

        $soapAction = SoapAction::getChildrenOfClass($xml);
        Assert::maxCount(
            $soapAction,
            1,
            'No more than one SoapAction element allowed in <wsa:ProblemAction>.',
            TooManyElementsException::class,
        );

        return new static(
            array_last($action),
            array_last($soapAction),
            self::getAttributesNSFromXML($xml),
        );
    }
}
