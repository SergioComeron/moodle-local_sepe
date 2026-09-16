<?php

declare(strict_types=1);

namespace Sepe\Soap;

use DOMDocument;
use DOMElement;
use RuntimeException;

final class RequestParser
{
    public function __construct(
        public readonly DOMDocument $document,
        public readonly string $operation,
        public readonly DOMElement $bodyElement,
    ) {
    }

    public static function parse(string $xml): self
    {
        if (trim($xml) === '') {
            throw new RuntimeException('Cuerpo SOAP vacío.');
        }

        $document = new DOMDocument('1.0', 'UTF-8');
        $document->preserveWhiteSpace = false;
        if (!@$document->loadXML($xml, LIBXML_NONET | LIBXML_NOERROR)) {
            throw new RuntimeException('XML SOAP mal formado.');
        }

        $envelope = $document->documentElement;
        if ($envelope === null || $envelope->localName !== 'Envelope') {
            throw new RuntimeException('No es un Envelope SOAP 1.1.');
        }

        $body = null;
        foreach ($envelope->childNodes as $child) {
            if ($child instanceof DOMElement && $child->localName === 'Body') {
                $body = $child;
                break;
            }
        }
        if ($body === null) {
            throw new RuntimeException('Falta soap:Body.');
        }

        $operationEl = null;
        foreach ($body->childNodes as $child) {
            if ($child instanceof DOMElement) {
                $operationEl = $child;
                break;
            }
        }
        if ($operationEl === null) {
            throw new RuntimeException('No hay operación en soap:Body.');
        }

        $operation = $operationEl->localName;
        if (!in_array($operation, Namespaces::OPERATIONS, true)) {
            throw new RuntimeException('Operación no soportada: ' . $operation);
        }

        return new self($document, $operation, $operationEl);
    }

    /**
     * @return array<string, mixed>
     */
    public function payloadAsArray(string $localName): array
    {
        $el = XmlArray::findDescendant($this->bodyElement, $localName);
        if ($el === null) {
            return [];
        }
        $data = XmlArray::fromElement($el);

        return is_array($data) ? $data : [];
    }
}
