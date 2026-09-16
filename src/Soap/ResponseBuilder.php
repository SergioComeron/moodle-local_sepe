<?php

declare(strict_types=1);

namespace Sepe\Soap;

use DOMDocument;
use DOMElement;
use Sepe\Domain\ActionId;
use Sepe\Domain\Center;
use Sepe\Domain\ReturnCode;

final class ResponseBuilder
{
    public function fault(string $faultcode, string $faultstring): string
    {
        $doc = $this->newEnvelope();
        $body = $this->body($doc);
        $fault = $doc->createElementNS(Namespaces::SOAP, 'soap:Fault');
        $body->appendChild($fault);
        $fault->appendChild($this->textEl($doc, 'faultcode', $faultcode));
        $fault->appendChild($this->textEl($doc, 'faultstring', $faultstring));

        return $doc->saveXML() ?: '';
    }

    /**
     * @param array<string, mixed> $datos
     */
    public function datosCentro(string $operation, ReturnCode $code, string $label, array $datos): string
    {
        $doc = $this->newEnvelope();
        $response = $this->operationResponse($doc, $operation);
        $resp = $this->salida($doc, $response, 'RESPUESTA_DATOS_CENTRO');
        $this->codigoYEtiqueta($doc, $resp, $code, $label);
        $datosEl = $doc->createElementNS(Namespaces::ENTSAL, 'entsal:DATOS_IDENTIFICATIVOS');
        $resp->appendChild($datosEl);
        XmlArray::appendAssoc($doc, $datosEl, $datos);

        return $doc->saveXML() ?: '';
    }

    /**
     * @param array<string, mixed> $accion
     */
    public function obtAccion(string $operation, ReturnCode $code, string $label, array $accion): string
    {
        $doc = $this->newEnvelope();
        $response = $this->operationResponse($doc, $operation);
        $resp = $this->salida($doc, $response, 'RESPUESTA_OBT_ACCION');
        $this->codigoYEtiqueta($doc, $resp, $code, $label);
        $accionEl = $doc->createElementNS(Namespaces::ENTSAL, 'entsal:ACCION_FORMATIVA');
        $resp->appendChild($accionEl);
        XmlArray::appendAssoc($doc, $accionEl, $accion);

        return $doc->saveXML() ?: '';
    }

    /**
     * @param list<ActionId> $ids
     */
    public function listaAcciones(ReturnCode $code, string $label, array $ids): string
    {
        $doc = $this->newEnvelope();
        $response = $this->operationResponse($doc, 'obtenerListaAcciones');
        $resp = $this->salida($doc, $response, 'RESPUESTA_OBT_LISTA_ACCIONES');
        $this->codigoYEtiqueta($doc, $resp, $code, $label);
        foreach ($ids as $id) {
            $idEl = $doc->createElementNS(Namespaces::ENTSAL, 'entsal:ID_ACCION');
            $resp->appendChild($idEl);
            $idEl->appendChild($this->textEl($doc, 'ORIGEN_ACCION', $id->origen));
            $idEl->appendChild($this->textEl($doc, 'CODIGO_ACCION', $id->codigo));
        }

        return $doc->saveXML() ?: '';
    }

    public function eliminarAccion(ReturnCode $code, string $label): string
    {
        $doc = $this->newEnvelope();
        $response = $this->operationResponse($doc, 'eliminarAccion');
        $resp = $this->salida($doc, $response, 'RESPUESTA_ELIMINAR_ACCION');
        $this->codigoYEtiqueta($doc, $resp, $code, $label);

        return $doc->saveXML() ?: '';
    }

    public function centerToDatos(Center $center): array
    {
        return $center->toDatosIdentificativos();
    }

    /**
     * ACCION_FORMATIVA mínima estructuralmente válida (XSD) cuando no hay datos.
     *
     * @return array<string, mixed>
     */
    public function emptyAccion(ActionId $id): array
    {
        return [
            'ID_ACCION' => [
                'ORIGEN_ACCION' => $id->origen !== '' ? $id->origen : '00',
                'CODIGO_ACCION' => $id->codigo !== '' ? $id->codigo : str_repeat('0', 30),
            ],
            'SITUACION' => '00',
            'ID_ESPECIALIDAD_PRINCIPAL' => [
                'ORIGEN_ESPECIALIDAD' => '00',
                'AREA_PROFESIONAL' => '0000',
                'CODIGO_ESPECIALIDAD' => str_repeat('0', 14),
            ],
            'DURACION' => 0,
            'FECHA_INICIO' => '01/01/1970',
            'FECHA_FIN' => '01/01/1970',
            'IND_ITINERARIO_COMPLETO' => 'NO',
            'TIPO_FINANCIACION' => '00',
            'NUMERO_ASISTENTES' => 0,
            'DESCRIPCION_ACCION' => [
                'DENOMINACION_ACCION' => '-',
                'INFORMACION_GENERAL' => '',
                'HORARIOS' => '',
                'REQUISITOS' => '',
                'CONTACTO_ACCION' => '',
            ],
            'ESPECIALIDADES_ACCION' => [],
            'PARTICIPANTES' => [],
        ];
    }

    public static function padErrorLabel(string $message): string
    {
        $truncated = mb_substr($message, 0, 250);
        $len = mb_strlen($truncated);
        if ($len < 250) {
            $truncated .= str_repeat(' ', 250 - $len);
        }

        return $truncated;
    }

    private function newEnvelope(): DOMDocument
    {
        $doc = new DOMDocument('1.0', 'UTF-8');
        $doc->formatOutput = true;
        $envelope = $doc->createElementNS(Namespaces::SOAP, 'soap:Envelope');
        $envelope->setAttributeNS('http://www.w3.org/2000/xmlns/', 'xmlns:impl', Namespaces::IMPL);
        $envelope->setAttributeNS('http://www.w3.org/2000/xmlns/', 'xmlns:entsal', Namespaces::ENTSAL);
        $envelope->setAttributeNS('http://www.w3.org/2000/xmlns/', 'xmlns:salida', Namespaces::SALIDA);
        $envelope->setAttributeNS('http://www.w3.org/2000/xmlns/', 'xmlns:xsi', Namespaces::XSI);
        $doc->appendChild($envelope);
        $body = $doc->createElementNS(Namespaces::SOAP, 'soap:Body');
        $envelope->appendChild($body);

        return $doc;
    }

    private function body(DOMDocument $doc): DOMElement
    {
        $body = $doc->getElementsByTagNameNS(Namespaces::SOAP, 'Body')->item(0);
        assert($body instanceof DOMElement);

        return $body;
    }

    private function operationResponse(DOMDocument $doc, string $operation): DOMElement
    {
        $el = $doc->createElementNS(Namespaces::IMPL, 'impl:' . $operation . 'Response');
        $this->body($doc)->appendChild($el);

        return $el;
    }

    private function salida(DOMDocument $doc, DOMElement $parent, string $name): DOMElement
    {
        $el = $doc->createElementNS(Namespaces::SALIDA, 'salida:' . $name);
        $parent->appendChild($el);

        return $el;
    }

    private function codigoYEtiqueta(DOMDocument $doc, DOMElement $resp, ReturnCode $code, string $label): void
    {
        $resp->appendChild($this->textEl($doc, 'CODIGO_RETORNO', (string) $code->value));
        $resp->appendChild($this->textEl($doc, 'ETIQUETA_ERROR', self::padErrorLabel($label)));
    }

    private function textEl(DOMDocument $doc, string $name, string $value): DOMElement
    {
        $el = $doc->createElement($name);
        $el->appendChild($doc->createTextNode($value));

        return $el;
    }
}
