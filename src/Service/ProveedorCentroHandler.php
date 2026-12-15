<?php

declare(strict_types=1);

namespace Sepe\Service;

use Sepe\Domain\ActionId;
use Sepe\Domain\Center;
use Sepe\Domain\ReturnCode;
use Sepe\Repository\AccionRepositoryInterface;
use Sepe\Repository\CenterRepositoryInterface;
use Sepe\Soap\RequestParser;
use Sepe\Soap\ResponseBuilder;

/**
 * Operaciones del portType IProveedorCentroEndPoint.
 * La persistencia va por interfaces para poder enchufar Moodle más adelante.
 */
final class ProveedorCentroHandler
{
    public function __construct(
        private readonly CenterRepositoryInterface $centers,
        private readonly AccionRepositoryInterface $acciones,
        private readonly ResponseBuilder $responses,
    ) {
    }

    public function handle(RequestParser $request): string
    {
        return match ($request->operation) {
            'crearCentro' => $this->crearCentro($request),
            'obtenerDatosCentro' => $this->obtenerDatosCentro(),
            'crearAccion' => $this->crearAccion($request),
            'obtenerAccion' => $this->obtenerAccion($request),
            'obtenerListaAcciones' => $this->obtenerListaAcciones(),
            'eliminarAccion' => $this->eliminarAccion($request),
            default => $this->responses->fault('soap:Client', 'Operación no soportada.'),
        };
    }

    private function crearCentro(RequestParser $request): string
    {
        $datos = $request->payloadAsArray('DATOS_IDENTIFICATIVOS');
        $center = Center::fromDatosIdentificativos($datos);
        if (!$center->isComplete()) {
            $fallback = $this->centers->find() ?? $center;

            return $this->responses->datosCentro(
                'crearCentro',
                ReturnCode::BadParameter,
                'Error en parametro',
                $fallback->toDatosIdentificativos(),
            );
        }

        if ($this->acciones->count() > 0) {
            $current = $this->centers->find() ?? $center;

            return $this->responses->datosCentro(
                'crearCentro',
                ReturnCode::BusinessWarning,
                'Centro con acciones',
                $current->toDatosIdentificativos(),
            );
        }

        $this->centers->save($center);

        return $this->responses->datosCentro(
            'crearCentro',
            ReturnCode::Ok,
            'Correcto',
            $center->toDatosIdentificativos(),
        );
    }

    private function obtenerDatosCentro(): string
    {
        $center = $this->centers->find();
        if ($center === null) {
            return $this->responses->datosCentro(
                'obtenerDatosCentro',
                ReturnCode::InternalError,
                'Centro no disponible',
                (new Center('', '', '', '', '', '', ''))->toDatosIdentificativos(),
            );
        }

        return $this->responses->datosCentro(
            'obtenerDatosCentro',
            ReturnCode::Ok,
            'Correcto',
            $center->toDatosIdentificativos(),
        );
    }

    private function crearAccion(RequestParser $request): string
    {
        $accion = $request->payloadAsArray('ACCION_FORMATIVA');
        $id = $this->idFromArray($accion['ID_ACCION'] ?? []);
        if (!$id->isComplete()) {
            return $this->responses->obtAccion(
                'crearAccion',
                ReturnCode::BadParameter,
                'Error en parametro',
                $accion !== [] ? $accion : $this->responses->emptyAccion($id),
            );
        }

        if ($this->acciones->find($id) !== null) {
            return $this->responses->obtAccion(
                'crearAccion',
                ReturnCode::BusinessWarning,
                'Accion existente',
                $accion,
            );
        }

        $this->acciones->save($id, $accion);

        return $this->responses->obtAccion('crearAccion', ReturnCode::Ok, 'Correcto', $accion);
    }

    private function obtenerAccion(RequestParser $request): string
    {
        $id = $this->idFromArray($request->payloadAsArray('ID_ACCION'));
        if (!$id->isComplete()) {
            return $this->responses->obtAccion(
                'obtenerAccion',
                ReturnCode::BadParameter,
                'Error en parametro',
                $this->responses->emptyAccion($id),
            );
        }

        $accion = $this->acciones->find($id);
        if ($accion === null) {
            return $this->responses->obtAccion(
                'obtenerAccion',
                ReturnCode::BadParameter,
                'Accion no encontrada',
                $this->responses->emptyAccion($id),
            );
        }

        return $this->responses->obtAccion('obtenerAccion', ReturnCode::Ok, 'Correcto', $accion);
    }

    private function obtenerListaAcciones(): string
    {
        return $this->responses->listaAcciones(ReturnCode::Ok, 'Correcto', $this->acciones->list_ids());
    }

    private function eliminarAccion(RequestParser $request): string
    {
        $id = $this->idFromArray($request->payloadAsArray('ID_ACCION'));
        if (!$id->isComplete()) {
            return $this->responses->eliminarAccion(ReturnCode::BadParameter, 'Error en parametro');
        }

        if (!$this->acciones->delete($id)) {
            return $this->responses->eliminarAccion(ReturnCode::BadParameter, 'Accion no encontrada');
        }

        return $this->responses->eliminarAccion(ReturnCode::Ok, 'Correcto');
    }

    /**
     * @param array<string, mixed> $raw
     */
    private function idFromArray(mixed $raw): ActionId
    {
        if (!is_array($raw)) {
            return new ActionId('', '');
        }

        return new ActionId(
            (string) ($raw['ORIGEN_ACCION'] ?? ''),
            (string) ($raw['CODIGO_ACCION'] ?? ''),
        );
    }
}
