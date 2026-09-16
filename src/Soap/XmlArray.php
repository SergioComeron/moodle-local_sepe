<?php

declare(strict_types=1);

namespace Sepe\Soap;

use DOMDocument;
use DOMElement;

/**
 * Convierte subárboles XML (elementFormDefault=unqualified) a arrays y viceversa.
 */
final class XmlArray
{
    /**
     * @return array<string, mixed>|string
     */
    public static function fromElement(DOMElement $element): array|string
    {
        $children = [];
        foreach ($element->childNodes as $child) {
            if (!$child instanceof DOMElement) {
                continue;
            }
            $name = $child->localName;
            $value = self::fromElement($child);
            if (!array_key_exists($name, $children)) {
                $children[$name] = $value;
                continue;
            }
            if (!self::isList($children[$name])) {
                $children[$name] = [$children[$name]];
            }
            $children[$name][] = $value;
        }

        if ($children !== []) {
            return $children;
        }

        if ($element->hasAttributeNS(Namespaces::XSI, 'nil')
            && in_array(strtolower($element->getAttributeNS(Namespaces::XSI, 'nil')), ['true', '1'], true)
        ) {
            return '';
        }

        return trim($element->textContent);
    }

    public static function firstChildByLocalName(DOMElement $parent, string $localName): ?DOMElement
    {
        foreach ($parent->childNodes as $child) {
            if ($child instanceof DOMElement && $child->localName === $localName) {
                return $child;
            }
        }

        return null;
    }

    /**
     * @param array<string, mixed> $data
     */
    public static function appendAssoc(DOMDocument $doc, DOMElement $parent, array $data): void
    {
        foreach ($data as $name => $value) {
            if (is_array($value) && self::isList($value)) {
                foreach ($value as $item) {
                    self::appendNamed($doc, $parent, (string) $name, $item);
                }
                continue;
            }
            self::appendNamed($doc, $parent, (string) $name, $value);
        }
    }

    public static function appendNamed(DOMDocument $doc, DOMElement $parent, string $name, mixed $value): void
    {
        $child = $doc->createElement($name);
        $parent->appendChild($child);
        if (is_array($value)) {
            if ($value === []) {
                return;
            }
            if (self::isList($value)) {
                return;
            }
            /** @var array<string, mixed> $value */
            self::appendAssoc($doc, $child, $value);

            return;
        }
        if ($value === null) {
            $child->setAttributeNS(Namespaces::XSI, 'xsi:nil', 'true');

            return;
        }
        $child->appendChild($doc->createTextNode((string) $value));
    }

    public static function findDescendant(DOMElement $root, string $localName): ?DOMElement
    {
        if ($root->localName === $localName) {
            return $root;
        }
        $found = self::firstChildByLocalName($root, $localName);
        if ($found !== null) {
            return $found;
        }
        foreach ($root->childNodes as $child) {
            if ($child instanceof DOMElement) {
                $nested = self::findDescendant($child, $localName);
                if ($nested !== null) {
                    return $nested;
                }
            }
        }

        return null;
    }

    private static function isList(mixed $value): bool
    {
        return is_array($value) && $value !== [] && array_is_list($value);
    }
}
