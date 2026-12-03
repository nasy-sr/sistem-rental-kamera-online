<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('pesanan:lepaskan-hold')->everyFiveMinutes();
