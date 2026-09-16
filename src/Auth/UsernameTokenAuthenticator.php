<?php

declare(strict_types=1);

namespace Sepe\Auth;

use DOMDocument;
use DOMXPath;

/**
 * WS-Security UsernameToken Profile 1.0, PasswordText.
 *
 * El SEPE autentica como cliente de ESTE endpoint (no llamamos nosotros al SEPE).
 */
final class UsernameTokenAuthenticator
{
    public const WSSE_NS = 'http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-wssecurity-secext-1.0.xsd';
    public const PASSWORD_TEXT = 'http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-username-token-profile-1.0#PasswordText';

    public function __construct(
        private readonly string $expectedUsername,
        private readonly string $expectedPassword,
    ) {
    }

    public function authenticate(DOMDocument $envelope): void
    {
        $xpath = new DOMXPath($envelope);
        $xpath->registerNamespace('wsse', self::WSSE_NS);
        $xpath->registerNamespace('s', 'http://schemas.xmlsoap.org/soap/envelope/');

        $username = $this->firstText($xpath, '//wsse:UsernameToken/wsse:Username');
        $passwordNode = $this->firstElement($xpath, '//wsse:UsernameToken/wsse:Password');

        if ($username === null || $passwordNode === null) {
            throw new AuthenticationException('Falta UsernameToken (WS-Security UsernameToken Profile 1.0).');
        }

        $type = $passwordNode->getAttribute('Type');
        if ($type !== '' && $type !== self::PASSWORD_TEXT) {
            throw new AuthenticationException('Solo se admite PasswordText.');
        }

        $password = trim($passwordNode->textContent);
        $userOk = hash_equals($this->expectedUsername, $username);
        $passOk = hash_equals($this->expectedPassword, $password);

        if (!$userOk || !$passOk) {
            throw new AuthenticationException('Credenciales WS-Security no válidas.');
        }
    }

    private function firstText(DOMXPath $xpath, string $query): ?string
    {
        $el = $this->firstElement($xpath, $query);
        if ($el === null) {
            return null;
        }
        $text = trim($el->textContent);

        return $text === '' ? null : $text;
    }

    private function firstElement(DOMXPath $xpath, string $query): ?\DOMElement
    {
        $nodes = $xpath->query($query);
        if ($nodes === false || $nodes->length === 0) {
            return null;
        }
        $node = $nodes->item(0);

        return $node instanceof \DOMElement ? $node : null;
    }
}
