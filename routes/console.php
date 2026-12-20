<?php

use Illuminate\Support\Facades\Schedule;

// Timer event BPMN: awasi tenggat SLA dan penutupan otomatis.
Schedule::command('aspirasi:periksa-sla')->everyFiveMinutes()->withoutOverlapping();
