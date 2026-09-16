<?php

declare(strict_types=1);

namespace Sepe\Domain;

/**
 * codigo_retorno del XSD: entero entre -2 y 2.
 */
enum ReturnCode: int
{
    case InternalError = -1;
    case Reserved = -2;
    case Ok = 0;
    case BusinessWarning = 1;
    case BadParameter = 2;
}
