<?php

use Illuminate\Support\Facades\Schedule;

/* | Console Routes */

// Schedule reprocess command every 5 minutes to pick up stuck tickets
Schedule::command('tickets:reprocess-stuck')->everyFiveMinutes();

// Schedule restore failed tickets command daily to recover any lost ones
Schedule::command('tickets:restore-failed')->daily();
