<?php

namespace App\Services;

use Config\Database;
use InvalidArgumentException;

class AttendanceService
{
    public const STATUSES = ['Present', 'Absent', 'Late', 'Excused'];

    public function today(): string
    {
        return date('Y-m-d');
    }

    public function officers(?string $day = null): array
    {
        $day ??= $this->today();
        $db = Database::connect();
        $attendance = $db->prefixTable('attendance');
        $officers = $db->table('officers o')->select('o.*, a.status, a.event_name, a.recorded_on')
            ->join($attendance . ' a', 'o.id = a.officer_id AND a.recorded_on = ' . $db->escape($day), 'left')
            ->orderBy('o.name', 'ASC')->get()->getResultArray();
        foreach ($officers as &$officer) {
            $officer['id'] = (int) $officer['id'];
            $officer['profile_photo'] = empty($officer['photo']) ? null
                : base_url('uploads/' . rawurlencode(basename($officer['photo'])));
        }
        return $officers;
    }

    public function record(int $officerId, string $status, string $event = ''): void
    {
        if (!in_array($status, self::STATUSES, true) || strlen($event) > 255) {
            throw new InvalidArgumentException('Choose a valid status and an event name of at most 255 characters.');
        }
        $db = Database::connect();
        if (!$db->table('officers')->where('id', $officerId)->countAllResults()) {
            throw new InvalidArgumentException('Officer not found.');
        }
        // One atomic upsert for the current day; older days remain untouched.
        $db->table('attendance')->onConstraint(['officer_id', 'recorded_on'])->upsert([
            'officer_id' => $officerId, 'recorded_on' => $this->today(), 'status' => $status,
            'event_name' => trim($event), 'created_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public function clear(array $ids): void
    {
        if ($ids === [] || count($ids) > 500 || array_filter($ids, static fn ($id) =>
            filter_var($id, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) === false)) {
            throw new InvalidArgumentException('Select between 1 and 500 valid officer IDs.');
        }
        Database::connect()->table('attendance')->where('recorded_on', $this->today())
            ->whereIn('officer_id', array_unique($ids))->delete();
    }
}
