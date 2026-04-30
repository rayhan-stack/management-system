<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    const STATUS_STARTED = "on_started";
    const STATUS_IN_PDOGRESS = "on_progress";
    const STATUS_COMPLETED = "on_completed";

    const PRIORTY_LOW = "low";
    const PRIORTY_MID = "mid";
    const PRIORRTY_HIGH = "high";

    protected $fillable = [
      "title",
      "description",
      "status",
      "priority",
      "deadline",
      "created_by",
      "assigned_to",
      "milestone_id"
    ];

    public static function getAvailableStatus(): array {
        return [
          self::STATUS_STARTED,
          self::STATUS_IN_PDOGRESS,
          self::STATUS_COMPLETED,
        ];
    }
    public function getAvailablePriority(): array {
        return [
         self::PRIORTY_LOW,
         self::PRIORTY_MID,
         self::PRIORRTY_HIGH,
        ];
    }
    // buat 3 status progress
    // buat 3 status priority
    // buat fillable untuk filter data yang masuk
}
