<?php

declare(strict_types=1);

namespace Sepe\Repository;

use Sepe\Domain\ActionId;

/**
 * Proyecta ACCION_FORMATIVA (array WSDL) a columnas de local_sepe_action.
 */
final class ActionRecord
{
    /**
     * @param array<string, mixed> $accion
     * @return array<string, mixed>
     */
    public static function fromPayload(ActionId $id, array $accion, int $courseid = 0): array
    {
        $desc = is_array($accion['DESCRIPCION_ACCION'] ?? null) ? $accion['DESCRIPCION_ACCION'] : [];
        $spec = is_array($accion['ID_ESPECIALIDAD_PRINCIPAL'] ?? null) ? $accion['ID_ESPECIALIDAD_PRINCIPAL'] : [];

        return [
            'origen' => $id->origen,
            'codigo' => $id->codigo,
            'courseid' => $courseid,
            'situation' => (string) ($accion['SITUACION'] ?? '00'),
            'specialtyorigin' => (string) ($spec['ORIGEN_ESPECIALIDAD'] ?? '00'),
            'professionalarea' => (string) ($spec['AREA_PROFESIONAL'] ?? '0000'),
            'specialtycode' => (string) ($spec['CODIGO_ESPECIALIDAD'] ?? '00000000000000'),
            'duration' => (int) ($accion['DURACION'] ?? 0),
            'startdate' => (string) ($accion['FECHA_INICIO'] ?? '01/01/1970'),
            'enddate' => (string) ($accion['FECHA_FIN'] ?? '01/01/1970'),
            'fullitinerary' => (string) ($accion['IND_ITINERARIO_COMPLETO'] ?? 'NO'),
            'financingtype' => (string) ($accion['TIPO_FINANCIACION'] ?? '00'),
            'attendees' => (int) ($accion['NUMERO_ASISTENTES'] ?? 0),
            'name' => (string) ($desc['DENOMINACION_ACCION'] ?? '-'),
            'generalinfo' => (string) ($desc['INFORMACION_GENERAL'] ?? ''),
            'schedule' => (string) ($desc['HORARIOS'] ?? ''),
            'requirements' => (string) ($desc['REQUISITOS'] ?? ''),
            'contact' => (string) ($desc['CONTACTO_ACCION'] ?? ''),
            'payload' => json_encode($accion, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
        ];
    }

    /**
     * @param array<string, mixed> $fields
     * @return array<string, mixed>
     */
    public static function payloadFromFields(array $fields): array
    {
        $id = new ActionId((string) ($fields['origen'] ?? ''), (string) ($fields['codigo'] ?? ''));
        $accion = [
            'ID_ACCION' => [
                'ORIGEN_ACCION' => $id->origen,
                'CODIGO_ACCION' => $id->codigo,
            ],
            'SITUACION' => (string) ($fields['situation'] ?? '00'),
            'ID_ESPECIALIDAD_PRINCIPAL' => [
                'ORIGEN_ESPECIALIDAD' => (string) ($fields['specialtyorigin'] ?? '00'),
                'AREA_PROFESIONAL' => (string) ($fields['professionalarea'] ?? '0000'),
                'CODIGO_ESPECIALIDAD' => (string) ($fields['specialtycode'] ?? '00000000000000'),
            ],
            'DURACION' => (int) ($fields['duration'] ?? 0),
            'FECHA_INICIO' => (string) ($fields['startdate'] ?? '01/01/1970'),
            'FECHA_FIN' => (string) ($fields['enddate'] ?? '01/01/1970'),
            'IND_ITINERARIO_COMPLETO' => (string) ($fields['fullitinerary'] ?? 'NO'),
            'TIPO_FINANCIACION' => (string) ($fields['financingtype'] ?? '00'),
            'NUMERO_ASISTENTES' => (int) ($fields['attendees'] ?? 0),
            'DESCRIPCION_ACCION' => [
                'DENOMINACION_ACCION' => (string) ($fields['name'] ?? '-'),
                'INFORMACION_GENERAL' => (string) ($fields['generalinfo'] ?? ''),
                'HORARIOS' => (string) ($fields['schedule'] ?? ''),
                'REQUISITOS' => (string) ($fields['requirements'] ?? ''),
                'CONTACTO_ACCION' => (string) ($fields['contact'] ?? ''),
            ],
            'ESPECIALIDADES_ACCION' => [],
            'PARTICIPANTES' => [],
        ];

        if (!empty($fields['payload'])) {
            $existing = json_decode((string) $fields['payload'], true);
            if (is_array($existing)) {
                $accion['ESPECIALIDADES_ACCION'] = $existing['ESPECIALIDADES_ACCION'] ?? [];
                $accion['PARTICIPANTES'] = $existing['PARTICIPANTES'] ?? [];
            }
        }

        return $accion;
    }

    /**
     * @param array<string, mixed>|object $row
     * @return array<string, mixed>
     */
    public static function toPayload(array|object $row): array
    {
        $payload = is_array($row) ? ($row['payload'] ?? '') : ($row->payload ?? '');
        $decoded = json_decode((string) $payload, true);
        if (is_array($decoded) && $decoded !== []) {
            return $decoded;
        }

        return self::payloadFromFields(is_array($row) ? $row : (array) $row);
    }
}
