<?php

declare(strict_types=1);

namespace Sepe\Soap;

final class Namespaces
{
    public const SOAP = 'http://schemas.xmlsoap.org/soap/envelope/';
    public const IMPL = 'http://impl.ws.application.proveedorcentro.meyss.spee.es';
    public const ENTSAL = 'http://entsal.bean.domain.common.proveedorcentro.meyss.spee.es';
    public const SALIDA = 'http://salida.bean.domain.common.proveedorcentro.meyss.spee.es';
    public const XSI = 'http://www.w3.org/2001/XMLSchema-instance';

    public const OPERATIONS = [
        'crearCentro',
        'obtenerDatosCentro',
        'crearAccion',
        'obtenerAccion',
        'obtenerListaAcciones',
        'eliminarAccion',
    ];
}
